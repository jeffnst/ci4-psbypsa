<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class QueueTest extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'App';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'queue:test';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = '';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'command:name [arguments] [options]';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
   public function run(array $params)
    {
        CLI::write('LANGKAH 1: Memuat file konfigurasi "Queue"...', 'yellow');
        $config = config('Queue');

        if ($config === null) {
            CLI::error('GAGAL: config("Queue") mengembalikan NULL. Masalah pada config loader.');
            return;
        }
        CLI::write('BERHASIL: Konfigurasi berhasil dimuat.', 'green');
        echo PHP_EOL;

        //----------------------------------------------------

        $className = '\CodeIgniter\Queue\Queue';
        CLI::write('LANGKAH 2: Mengecek apakah class "' . $className . '" ada...', 'yellow');
        
        if (!class_exists($className)) {
            CLI::error('GAGAL: class_exists() mengembalikan FALSE. Autoloader tidak dapat menemukan class Queue.');
            return;
        }
        CLI::write('BERHASIL: Class ditemukan oleh autoloader.', 'green');
        echo PHP_EOL;

        //----------------------------------------------------

        CLI::write('LANGKAH 3: Mencoba membuat instance objek "new ' . $className . '()"...', 'yellow');
        try {
            $queueObject = new \CodeIgniter\Queue\Queue($config);
            // INI BAGIAN YANG DIPERBAIKI
            CLI::write('BERHASIL: Objek Queue berhasil dibuat.', 'green');
            var_dump($queueObject);

        } catch (\Throwable $e) {
            CLI::error('[EXCEPTION] GAGAL membuat objek: ' . $e->getMessage());
        }
    }
}
