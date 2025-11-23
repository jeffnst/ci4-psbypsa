<?php

namespace App\Commands;

use App\Modules\Pesan\Models\EmailQueueModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\I18n\Time;

/**
 * Command ini bertugas mencari email yang siap dikirim (status=queued dan scheduled_at<=now)
 * dan mendaftarkannya ke dalam sistem queue (job worker) secara batch.
 *
 * Disarankan dijalankan via cron job setiap menit.
 * Example cron: * * * * * /usr/bin/php /var/www/html/spark email:scheduler
 */
class EmailScheduler extends BaseCommand
{
    protected $group       = 'Email';
    protected $name        = 'email:scheduler';
    protected $description = 'Mencari email yang siap kirim dari mail_queue dan mendaftarkannya ke job queue.';

    public function run(array $params)
    {
        $emailQueueModel = new EmailQueueModel();
        $queueService    = service('queue');
        $now             = Time::now()->toDateTimeString();

        // Ambil email yang 'queued' dan waktunya sudah tiba (atau tidak dijadwal)
        // Batasi jumlah (misal 100) agar tidak overload.
        $limit = 100;

        try {
            // 1. Ambil email yang siap
            $emails = $emailQueueModel
                ->where('status', 'queued')
                ->groupStart()
                ->where('scheduled_at IS NULL')
                ->orWhere('scheduled_at <=', $now)
                ->groupEnd()
                ->orderBy('created_at', 'ASC') // Proses yang paling lama menunggu dulu
                ->findAll($limit);

            if (empty($emails)) {
                CLI::write('Tidak ada email yang perlu dijadwalkan.', 'green');
                return;
            }

            // $idsToUpdate  = []; // Dihapus: Tidak lagi pakai batch update
            // $jobsToPush   = []; // Dihapus: Tidak lagi pakai batch push

            $pushedCount = 0; // Buat counter

            foreach ($emails as $email) {
                // $idsToUpdate[] = $email['id']; // Dihapus
                // $jobsToPush[] = [ ... ]; // Dihapus

                // [PERBAIKAN]
                // Proses satu per satu karena DatabaseHandler tidak support batch.
                // Kita gunakan try-catch di dalam loop agar jika 1 email gagal,
                // email lain tetap bisa masuk antrean.
                try {
                    // 1. Tandai email sebagai 'sending'
                    // Ini adalah langkah "atomic" untuk email ini
                    $emailQueueModel->update($email['id'], ['status' => 'sending']);

                    // 2. Push job-nya ke queue
                    $queueService->push('emailque', 'emailQue', ['id' => $email['id']]);

                    $pushedCount++;
                } catch (\Exception $e) {
                    // Jika satu email gagal (misal DB error), log dan lanjut ke email berikutnya
                    log_message('error', "[EmailScheduler] Gagal mendaftarkan job untuk email ID {$email['id']}: " . $e->getMessage());
                }
            }

            // 2. Blok 'whereIn' dan 'set status' dihapus
            // ... (sudah dipindahkan ke dalam loop) ...


            // 3. 'pushBatch' diganti dengan 'push' di dalam loop
            // $queueService->pushBatch('default', $jobsToPush); // Dihapus

            // Ubah pesan sukses untuk mencerminkan jumlah yang benar-benar di-push
            CLI::write("{$pushedCount} email berhasil didaftarkan ke queue.", 'green');
        } catch (\Exception $e) {
            log_message('error', '[EmailScheduler] Gagal: ' . $e->getMessage());
            CLI::error('Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
