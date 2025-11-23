<?php

namespace App\Jobs;

use CodeIgniter\Queue\BaseJob;
use CodeIgniter\Queue\Interfaces\JobInterface;
use CodeIgniter\CLI\CLI;
use CodeIgniter\I18n\Time;
use App\Modules\Pesan\Models\EmailQueueModel;

class EmailScheduler extends BaseJob implements JobInterface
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
    public function process()
    {
        $loop = 1;
      

        CLI::write('Memulai penjadwalan email...', 'green');
        while (true) {

            $startTime = microtime(true);
            sleep(10);
            CLI::write('looping ke :' . $loop++, 'green');

            $queueService    = service('queue');
            $now             = Time::now()->toDateTimeString();
            $limit = 100;
            // 1. Ambil email yang siap
            $emails = $this->emailQueueModel
                ->where('status', 'queued')
                ->groupStart()
                ->where('scheduled_at IS NULL')
                ->orWhere('scheduled_at <=', $now)
                ->groupEnd()
                ->orderBy('created_at', 'ASC') // Proses yang paling lama menunggu dulu
                ->findAll($limit);

            if (empty($emails)) {
                CLI::write('Tidak ada email yang perlu dijadwalkan.', 'green');
            }
            $pushedCount = 0;
            foreach ($emails as $email) {
                // $idsToUpdate[] = $email['id']; // Dihapus
                // $jobsToPush[] = [ ... ]; // Dihapus

                // [PERBAIKAN]
                // Proses satu per satu karena DatabaseHandler tidak support batch.
                // Kita gunakan try-catch di dalam loop agar jika 1 email gagal,
                // email lain tetap bisa masuk antrean.

                $delay = strtotime($email['scheduled_at']) - time();
                $delay = max(0, $delay); // jangan sampai negatif


                try {
                    // 1. Tandai email sebagai 'sending'
                    // Ini adalah langkah "atomic" untuk email ini
                    $this->emailQueueModel->update($email['id'], ['status' => 'sending']);

                    // 2. Push job-nya ke queue
                    $queueService->push('emailque', 'emailQue', ['id' => $email['id']]);

                    //// This job will be run not sooner than in 5 minutes
                    // service('queue')->setDelay(5 * MINUTE)->push('emails', 'email', ['message' => 'Email sent no sooner than 5 minutes from now']);

                    CLI::write("[{$pushedCount}] Mendaftarkan job untuk email ID {$email['id']} ke dalam queue.", 'green');

                    $pushedCount++;
                } catch (\Exception $e) {
                    // Jika satu email gagal (misal DB error), log dan lanjut ke email berikutnya
                    log_message('error', "[EmailScheduler] Gagal mendaftarkan job untuk email ID {$email['id']}: " . $e->getMessage());
                }
            }

            $endTime = microtime(true);
            $duration = $endTime - $startTime;
            CLI::write('looping ke : ' . $loop . ' selesai dalam ' . $duration . ' detik', 'green');
        } //endloop
    }
}
