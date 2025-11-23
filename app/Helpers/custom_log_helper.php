<?php

if (!function_exists('write_log')) {
    /**
     * Menulis pesan log kustom ke file terpisah.
     *
     * @param string $type Tipe log (misalnya: 'query', 'request', 'data').
     * @param string $message Pesan log yang akan ditulis.
     */
    function write_log(string $type, string $message): void
    {
        // Tentukan path direktori log
        $logPath = WRITEPATH . 'logs/';

        // Buat nama file log berdasarkan tipe dan tanggal
        $fileName = $type . '-' . date('Y-m-d') . '.log';

        // Buat pesan log dengan format [Waktu] Pesan
        $formattedMessage = '[' . date('Y-m-d H:i:s') . '] ' . $message . "\n";

        // Tulis pesan ke file log
        file_put_contents($logPath . $fileName, $formattedMessage, FILE_APPEND);
    }
}