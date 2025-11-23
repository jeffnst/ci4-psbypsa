<?php

namespace App\Jobs;

use App\Modules\Pesan\Models\EmailQueueModel;
// use CodeIgniter\I18n\Time; // <-- Dihapus
use CodeIgniter\Queue\BaseJob;
use CodeIgniter\Queue\Interfaces\JobInterface;
use Exception;

/**
 * Job untuk memproses dan mengirim email dari tabel mail_queue.
 * Job ini mengharapkan data ['id'] yang merupakan ID dari mail_queue.
 */
class EmailQue extends BaseJob implements JobInterface
{
    protected ?EmailQueueModel $emailQueueModel = null;

    /**
     * [BARU] Constructor yang benar
     * Ini memastikan $this->data terisi dan model diinisialisasi.
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data); // PENTING: Panggil parent constructor
        $this->emailQueueModel = new EmailQueueModel();
    }


    /**
     * @throws Exception
     */
    public function process()
    {
        // $this->emailQueueModel = new EmailQueueModel(); // Dipindah ke constructor
        log_message('error', 'step 1 -data : ' . print_r($this->data, true));
        // 1. Ambil ID dari data job
        $mailQueueId = $this->data['id'] ?? null;

        if (!$mailQueueId) {
            log_message('error', 'id mail queue tidak ada');
            throw new Exception('Email job gagal: Tidak ada ID mail_queue yang diberikan.');
        }

        // 2. Ambil data email dari database
        $queueItem = $this->emailQueueModel->find($mailQueueId);
        log_message('error', 'step 2 - queue item : ' . print_r($queueItem, true));

        if (!$queueItem) {
            log_message('error', 'queue item tidak ditemukan');
            log_message('warning', "Email job dibatalkan: Mail queue item {$mailQueueId} tidak ditemukan.");
            return true;
        }

        // 3. Cek status.
        if (in_array($queueItem['status'], ['sent', 'failed'])) {
            log_message('error', "step 3 - Email job dilewati: Mail queue item {$mailQueueId} sudah berstatus '{$queueItem['status']}'.");
            return true;
        }

        // 4. [DIPERBAIKI] Safety Check untuk scheduled_at menggunakan DateTime PHP
        if (!empty($queueItem['scheduled_at'])) {
            log_message('error', "step 4 - scheduled_at check: " . $queueItem['scheduled_at']);

            try {
                $scheduledTime = new \DateTime($queueItem['scheduled_at']);
                $now = new \DateTime();

                // Cek apakah waktu terjadwal MASIH di masa depan
                if ($scheduledTime > $now) {
                    // Waktu belum tiba. Kembalikan job ke queue (release)
                    $delayInSeconds = $scheduledTime->getTimestamp() - $now->getTimestamp();

                    log_message('error', "Email job {$mailQueueId} ditunda. Waktu belum tiba. Rilis {$delayInSeconds} detik.");

                    // [PERBAIKAN]
                    // 1. Panggil release() untuk mengatur penundaan
                    $this->release($delayInSeconds + 5);
                    // 2. Kembalikan false agar worker tahu job ini tidak selesai
                    return false;
                }
                // Jika waktu sudah lewat (sesuai permintaan "tidak strict"), maka Lanjutkan.

            } catch (\Exception $e) {
                // Tangani jika format tanggal salah
                log_message('error', "step 4 - Gagal parse tanggal: " . $e->getMessage());
                // Lanjutkan saja, anggap siap kirim
            }
        }

        // [BARU] Bungkus sisa proses dengan try/catch
        try {
            // 5. Tandai sebagai 'sending' (jika belum) dan tambah 'attempts'
            if ($queueItem['status'] !== 'sending') {
                $this->emailQueueModel->update($mailQueueId, [
                    'status'   => 'sending',
                    'attempts' => (int)$queueItem['attempts'] + 1,
                ]);
                log_message('error', 'step 5 - status bukan sending ' . print_r($queueItem, true));
            } else {
                $this->emailQueueModel->update($mailQueueId, [
                    'attempts' => (int)$queueItem['attempts'] + 1,
                ]);
                log_message('error', 'step 5 - status sending ' . print_r($queueItem, true));
            }

            // 6. Siapkan layanan email
            $emailSvc = service('email');
            $emailSvc->clear(true); // [BARU] Bersihkan state email service (penting dalam loop worker)

            $emailSvc->setTo($queueItem['recipient_email']);
            $emailSvc->setSubject($queueItem['subject']);
            log_message('error', 'step 6 - preparing email service with recipient: ' . $queueItem['recipient_email']);
            if (!empty($queueItem['body_html'])) {
                $emailSvc->setMessage($queueItem['body_html']);
                $emailSvc->setMailType('html');
            } else {
                $emailSvc->setMessage($queueItem['body_text'] ?? '');
                $emailSvc->setMailType('text');
            }

            if (!empty($queueItem['cc_json'])) {
                $cc = json_decode($queueItem['cc_json'], true);
                if (is_array($cc) && !empty($cc)) {
                    $emailSvc->setCC($cc);
                }
            }

            if (!empty($queueItem['bcc_json'])) {
                $bcc = json_decode($queueItem['bcc_json'], true);
                if (is_array($bcc) && !empty($bcc)) {
                    $emailSvc->setBCC($bcc);
                }
            }

            if (!empty($queueItem['attachments_json'])) {
                $attachments = json_decode($queueItem['attachments_json'], true);
                if (is_array($attachments)) {
                    foreach ($attachments as $att) {
                        if (is_string($att) && file_exists($att)) {
                            $emailSvc->attach($att);
                        } elseif (is_array($att) && isset($att['path']) && file_exists($att['path'])) {
                            $emailSvc->attach(
                                $att['path'],
                                '',
                                $att['name'] ?? '',
                                $att['mime'] ?? ''
                            );
                        }
                    }
                }
            }

            // 7. Kirim email
            $result = $emailSvc->send(false); // [DIPERBAIKI] Gunakan send(false)
            log_message('error', 'step 7 - result ' . print_r($result, true));

            // 8. Update status berdasarkan hasil
            if ($result) {
                // Sukses
                $this->emailQueueModel->update($mailQueueId, [
                    'status'     => 'sent',
                    'sent_at'    => date('Y-m-d H:i:s'), // [DIPERBAIKI]
                    'last_error' => null,
                ]);
                log_message('info', "Email job sukses: Mail queue item {$mailQueueId} terkirim ke {$queueItem['recipient_email']}.");
                return true;
            } else {
                // Gagal
                $error = $emailSvc->printDebugger(['headers', 'subject', 'body']);
                log_message('error', "Email job gagal (send false): Mail queue item {$mailQueueId}. Error: " . $error);
                throw new Exception($error); // Lempar error agar ditangkap oleh blok catch
            }
        } catch (Exception $e) {
            // 9. [BARU] Tangani kegagalan
            $this->emailQueueModel->update($mailQueueId, [
                'status'     => 'failed',
                'last_error' => $e->getMessage(),
            ]);

            log_message('error', "Email job gagal (catch): Mail queue item {$mailQueueId}. Error: " . $e->getMessage());

            throw $e; // Lempar lagi agar worker tahu job ini gagal
        }
    }
}
