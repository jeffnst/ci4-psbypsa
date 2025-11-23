<?php

namespace App\Modules\Members\Controllers;

use App\Controllers\BaseController;
use Config\Services;


class MembersController extends BaseController
{
   

    public function sendotp(): string
    {
           
     


        // generate OTP (contoh)
        $otp  = random_int(100000, 999999);
        $nama = 'Jeff'; // ambil dari user login / request sesuai kebutuhan

        // SIMPAN OTP ke DB/redis/sesi sesuai alurmu (expired 10 menit), contoh pseudo:
        // model->storeOtp($userId, $otp, now()+10min);

        // push ke queue: jobKey='email', data, queue name='emails'
        service('queue')->push('emails', 'email', [
            'recipient_email' => 'jeffnst6075@gmail.com',
            'subject'         => 'Kode Verifikasi (OTP)',
            'view'            => 'emails/email_otp',   // app/Views/emails/email_otp.php
            'view_data'       => [
                'nama_pengguna' => $nama,
                'otp'           => $otp,
            ],
        ]);

        return 'ok';

        
    }
}
