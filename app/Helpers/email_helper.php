<?php

// app/Helpers/email_helper.php

if (!function_exists('sendEmail')) {
    /**
     * Fungsi helper untuk mengirim email menggunakan library bawaan CodeIgniter 4.
     *
     * @param string $to      Alamat email tujuan.
     * @param string $subject Judul email.
     * @param string $message Isi pesan email (bisa berupa HTML).
     * @param array  $options Opsi tambahan (cc, bcc, attachments).
     * @return bool           TRUE jika berhasil, FALSE jika gagal.
     */
    function sendEmail(string $to, string $subject, string $message, array $options = []): bool
    {
        $email = \Config\Services::email();

        // Konfigurasi dasar diambil dari .env
        // Anda bisa menimpanya di sini jika perlu
        // $config['protocol'] = 'smtp';
        // $email->initialize($config);
        
        $email->setTo($to);
        $email->setSubject($subject);
        $email->setMessage($message);

        // Opsi tambahan
        if (isset($options['cc'])) {
            $email->setCC($options['cc']);
        }
        if (isset($options['bcc'])) {
            $email->setBCC($options['bcc']);
        }
        if (isset($options['attachments'])) {
            foreach ($options['attachments'] as $file) {
                $email->attach($file);
            }
        }

        if ($email->send()) {
            return true;
        } else {
            // Jika Anda ingin melihat debug error
            log_message('error', $email->printDebugger(['headers']));
            return false;
        }
    }
}