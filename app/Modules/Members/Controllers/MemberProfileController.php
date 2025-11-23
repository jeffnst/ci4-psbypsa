<?php

namespace App\Modules\Members\Controllers;

use App\Controllers\BaseController;
use App\Modules\Members\Models\MemberOtpModel;
use App\Modules\Members\Models\MemberProfileModel;
use App\Modules\Members\Models\MembersModel;
use CodeIgniter\I18n\Time;
use Exception;
use Ramsey\Uuid\Uuid;

class MemberProfileController extends BaseController
{
    protected $request;
    protected $session;
    protected $memberProfileModel;
    protected $memberModel;

    public function __construct()
    {

        $this->session = session();
        $this->memberProfileModel = new MemberProfileModel();
        $this->memberModel = new MembersModel();
    }

    public function index()
    {
        $email = session()->get('auth.email');
        $fullname = session()->get('auth.fullname');
        $whatsapp = session()->get('auth.no_whatsapp');
        $WAverified = session()->get('auth.whatsapp_verified') ?? false;
        $emailVerified = session()->get('auth.email_verified') ?? false;

        if ($WAverified) {
            $waClass = 'is-valid';
        } else {
            $waClass = 'is-invalid';
        }

        if ($emailVerified) {
            $emailClass = 'is-valid';
        } else {
            $emailClass = 'is-invalid';
        }
        return view('Members\profile_member', [
            'email' => $email,
            'fullname' => $fullname,
            'whatsapp' => $whatsapp,
            'WAverified' => $WAverified,
            'emailVerified' => $emailVerified,
            'waClass' => $waClass,
            'emailClass' => $emailClass
        ]);
    }

    public function sendEmailOtp(string $var = '')
    {

        $t0 = hrtime(true);

        // 0) Mode selector
        // Mode selector — default selalu JOB
        $mode = $var ?: ($this->request->getGetPost('mode') ?: 'job');
        $mode = strtolower($mode); // job | direct

        // 1) Ambil data dari session
        $email    = $this->session->get('auth.email');
        $fullname = $this->session->get('auth.fullname');

        if (empty($email)) {
            return json_fail('Email tidak ditemukan / sesi tidak valid.', ['mode' => $mode], 400);
        }
        $otpModel = new MemberOtpModel();
        $now      = Time::now();
        $expires  = $now->addMinutes(60)->toDateTimeString();

        // (Opsional) rate-limit server-side: jeda 120 detik
        // if ($this->tooSoon($email, 120)) { ... }

        // Cek apakah sudah punya OTP aktif
        $existing = $otpModel->where('otp_recipient', $email)->first();

        if ($existing && is_null($existing['used_at']) && $now->isBefore($existing['otp_expired'])) {
            // Masih aktif → pakai ulang kode yang sama (tidak update/insert)
            $otp = (string) $existing['otp_token'];
        } else {
            // Tidak ada / sudah dipakai / sudah expired → generate baru dan UPDATE baris (atau INSERT kalau belum ada)
            $otp = (string) random_int(100000, 999999);

            $payload = [
                'uuid'          => $existing['uuid'] ?? Uuid::uuid4()->toString(),
                'otp_recipient' => $email,
                'otp_token'     => $otp,
                'otp_expired'   => $expires,
                'otp_provider'  => 'email',
                'used_at'       => null,
                'updated_at'    => Time::now()->toDateTimeString(),
            ];

            try {
                if ($existing) {
                    // update baris lama (jaga 1 baris per email)
                    $otpModel->update($existing['id'], $payload);
                } else {
                    // insert pertama kali (akan terjaga oleh UNIQUE)
                    $otpModel->insert($payload);
                }
            } catch (\Throwable $e) {
                // Jika (rare) race condition menabrak UNIQUE, fallback ke update
                log_message('error', '[OTP_DB_UPSERT] {msg}', ['msg' => $e->getMessage()]);
                if ($existing) {
                    $otpModel->update($existing['id'], $payload);
                } else {
                    // Ambil ulang lalu update
                    $row = $otpModel->where('otp_recipient', $email)->first();
                    if ($row) $otpModel->update($row['id'], $payload);
                }
            }
        }
        // 4) Kirim sesuai mode
        try {
            if ($mode === 'job') {
                $this->enqueueEmailOtp($email, $fullname, $otp);
                $t1 = hrtime(true);
                return json_ok(
                    ['mode' => 'job', 'duration_ms' => (int) (($t1 - $t0) / 1e6)],
                    'OTP sedang dikirim, silakan cek email anda.'
                );
            }

            // --- direct (sinkron) ---
            // beri headroom untuk uji coba langsung (jangan ubah global max_execution_time)
            @set_time_limit(45);

            $this->sendEmailOtpDirect($email, $fullname, $otp);
            $t1 = hrtime(true);
            return json_ok(
                ['mode' => 'direct', 'duration_ms' => (int) (($t1 - $t0) / 1e6)],
                'OTP berhasil dikirim ke email Anda.'
            );
        } catch (Exception $e) {
            $t1 = hrtime(true);
            log_message('error', '[OTP_EMAIL_FATAL] {msg}', ['msg' => $e->getMessage()]);
            return json_fail(
                'Gagal mengirim email verifikasi. Coba lagi sebentar.',
                ['mode' => $mode, 'duration_ms' => (int) (($t1 - $t0) / 1e6)],
                502
            );
        }
    }

    /**
     * Kirim via queue (non-blocking).
     */
    protected function enqueueEmailOtp(string $email, ?string $fullname, string $otp): void
    {
        service('queue')->push('otpemail', 'sendOtpEmail', [
            'recipient_email' => $email,
            'subject'         => 'Kode Verifikasi (OTP) SISKOLOG - P3M USU',
            'view'            => 'emails/email_otp',
            'view_data'       => [
                'nama_pengguna' => $fullname ?: 'Pengguna',
                'otp'           => $otp,
            ],
        ]);
    }

    /**
     * Kirim langsung (sinkron) via CI4 Email.
     * Lempar Exception jika gagal.
     */
    protected function sendEmailOtpDirect(string $email, ?string $fullname, string $otp): void
    {
        $emailSvc = service('email');

        // Jika versi CI4 kamu mendukung setter timeout:
        if (method_exists($emailSvc, 'setSMTPTimeout')) {
            $emailSvc->setSMTPTimeout(12);
        }

        $emailSvc->setTo($email);
        $emailSvc->setSubject('Kode Verifikasi (OTP) SISKOLOG - P3M USU');
        $emailSvc->setMessage(view('emails/email_otp', [
            'nama_pengguna' => $fullname ?: 'Pengguna',
            'otp'           => $otp,
        ]));

        // pakai send(false) agar tak throw internal; kita ambil debug sendiri
        $ok = $emailSvc->send(false);
        if (! $ok) {
            $dbg = $emailSvc->printDebugger(['headers', 'subject']);
            log_message('error', '[OTP_EMAIL_ERROR] {dbg}', ['dbg' => $dbg]);
            throw new Exception('Email service failed to send.');
        }
    }

    /**
     * (Opsional) Rate-limit server-side — contoh sederhana pakai session.
     */
    protected function tooSoon(string $email, int $cooldownSec = 120): bool
    {
        $key   = 'otp_last_' . md5($email);
        $now   = time();
        $last  = (int) ($this->session->get($key) ?? 0);
        if ($last && ($now - $last) < $cooldownSec) {
            return true;
        }
        $this->session->set($key, $now);
        return false;
    }

    public function verifyEmailOtp($var = '')
    {
        $email = $this->session->get('auth.email');
        $otp   = (string) $this->request->getGetPost('otp');
        $now   = Time::now();

        if (empty($email) || empty($otp)) {
            return json_fail('Email atau OTP tidak boleh kosong.', [], 400);
        }

        $otpModel = new MemberOtpModel();
        $otpData  = $otpModel->where('otp_recipient', $email)
            ->where('otp_token', $otp)
            ->first();

        if (!$otpData) {
            return json_fail('Kode OTP salah.', [], 400);
        }
        if (!is_null($otpData['used_at'])) {
            return json_fail('Kode OTP ini sudah pernah digunakan.', [], 400);
        }
        if ($now->isAfter($otpData['otp_expired'])) {
            return json_fail('Kode OTP sudah kedaluwarsa.', [], 400);
        }

        // --- Sukses ---
        try {
            $nowString = $now->toDateTimeString();

            // 1. Tandai OTP sudah terpakai
            $otpModel->update($otpData['id'], ['used_at' => $nowString]);

            // 2. Update tabel members
            $this->memberModel->update($this->session->get('auth.id'), [
                'email_verified_at' => $nowString
            ]);

            // 3. Update session
            $this->session->set('auth.email_verified', $nowString);

            return json_ok([], 'Verifikasi email berhasil.');
        } catch (Exception $e) {
            log_message('error', '[OTP_VERIFY_EMAIL] ' . $e->getMessage());
            return json_fail('Terjadi kesalahan server saat verifikasi.', [], 500);
        }
    }

    public function sendWAotp($var = '')
    {
        $whatsapp = $this->session->get('auth.no_whatsapp');
        $fullname = $this->session->get('auth.fullname');

        if (empty($whatsapp)) {
            return json_fail('Nomor WhatsApp tidak ditemukan / sesi tidak valid.', [], 400);
        }

        // Logika "upsert" OTP sama seperti email, hanya beda recipient & provider
        $otpModel = new MemberOtpModel();
        $now      = Time::now();
        $expires  = $now->addMinutes(10)->toDateTimeString(); // WA OTP lebih singkat

        $existing = $otpModel->where('otp_recipient', $whatsapp)->first();
        $otp = (string) random_int(100000, 999999); // Selalu generate baru untuk WA?

        $payload = [
            'uuid'          => $existing['uuid'] ?? Uuid::uuid4()->toString(),
            'otp_recipient' => $whatsapp,
            'otp_token'     => $otp,
            'otp_expired'   => $expires,
            'otp_provider'  => 'whatsapp',
            'used_at'       => null,
            'updated_at'    => Time::now()->toDateTimeString(),
        ];

        try {
            if ($existing) {
                $otpModel->update($existing['id'], $payload);
            } else {
                $otpModel->insert($payload);
            }
        } catch (\Throwable $e) {
            log_message('error', '[OTP_WA_UPSERT] {msg}', ['msg' => $e->getMessage()]);
            // Fallback
            $row = $otpModel->where('otp_recipient', $whatsapp)->first();
            if ($row) $otpModel->update($row['id'], $payload);
        }

        // --- Kirim WA ---
        try {
            // Ini adalah bagian yang harus Anda implementasikan
            // $this->enqueueWAOtp($whatsapp, $fullname, $otp);
            log_message('debug', "[OTP_WA_STUB] Mengirim $otp ke $whatsapp");

            // Karena ini stub, kita return sukses agar flow-nya bisa dites
            return json_ok(
                ['mode' => 'job'],
                'OTP sedang dikirim ke WhatsApp Anda (STUB).'
            );
        } catch (Exception $e) {
            log_message('error', '[OTP_WA_FATAL] {msg}', ['msg' => $e->getMessage()]);
            return json_fail('Gagal mengirim WhatsApp verifikasi.', [], 502);
        }
    }

    public function verifyWAotp($var = '')
    {
        $whatsapp = $this->session->get('auth.no_whatsapp');
        $otp      = (string) $this->request->getGetPost('otp');
        $now      = Time::now();

        if (empty($whatsapp) || empty($otp)) {
            return json_fail('WhatsApp atau OTP tidak boleh kosong.', [], 400);
        }

        $otpModel = new MemberOtpModel();
        $otpData  = $otpModel->where('otp_recipient', $whatsapp)
            ->where('otp_token', $otp)
            ->first();

        if (!$otpData) {
            return json_fail('Kode OTP salah.', [], 400);
        }
        if (!is_null($otpData['used_at'])) {
            return json_fail('Kode OTP ini sudah pernah digunakan.', [], 400);
        }
        if ($now->isAfter($otpData['otp_expired'])) {
            return json_fail('Kode OTP sudah kedaluwarsa.', [], 400);
        }

        // --- Sukses ---
        try {
            $nowString = $now->toDateTimeString();

            // 1. Tandai OTP sudah terpakai
            $otpModel->update($otpData['id'], ['used_at' => $nowString]);

            // 2. Update tabel members
            $this->memberModel->update($this->session->get('auth.id'), [
                'whatsapp_verified_at' => $nowString
            ]);

            // 3. Update session
            $this->session->set('auth.whatsapp_verified', $nowString);

            return json_ok([], 'Verifikasi WhatsApp berhasil.');
        } catch (Exception $e) {
            log_message('error', '[OTP_VERIFY_WA] ' . $e->getMessage());
            return json_fail('Terjadi kesalahan server saat verifikasi.', [], 500);
        }
    }


    public function getProfile()
    {
        $memberID = $this->session->get('auth.id');
        $profile = $this->memberProfileModel->getMemberProfileByMemberID($memberID);

        // PERBAIKAN: Kembalikan objek data langsung, bukan array
        if ($profile) {
            return json_ok($profile);
        } else {
            // Handle jika profile belum ada, kirim data member dasar
            $member = $this->memberModel->findMemberById($memberID);
            return json_ok([
                'members_id' => $memberID,
                'fullname' => $member['fullname'],
                'email' => $member['email'],
                'no_whatsapp' => $member['no_whatsapp'],
                'whatsapp_verified_at' => $member['whatsapp_verified_at'],
                'email_verified_at' => $member['email_verified_at'],

                'photo' => null,
                'gender' => null,
                'dob' => null,
                'pob' => null,
                'marital' => null,
                'nik' => null,
                'alamat_ktp' => null,
                'agama' => null,
                'gelar_depan' => null,
                'gelar_belakang' => null,
                'suku_bangsa' => null,
                'kewarganegaraan' => null,
                'no_passport' => null,
                'bahasa_ibu' => null,
                'jumlah_anak' => null,
                'pendidikan_akhir' => null

            ]);
        }
    }

    public function updateProfile()
    {
        // 1. Cek metode request
        if (! $this->request->is('post')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Metode request tidak valid.'
            ])->setStatusCode(405);
        }

        // 2. Ambil ID user dari session (Saya asumsikan 'auth.id')
        $userId = $this->session->get('auth.id');
        if (empty($userId)) {
            /*  return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Sesi tidak valid. Silakan login kembali.'
            ])->setStatusCode(401); */
            json_fail('Sesi tidak valid. Silakan login kembali.', [], 401);
        }

        // 3. Aturan Validasi (PERBAIKAN: Ambil dari Model)
        $memberRules    = $this->memberModel->getValidationRules();
        $profileRules   = $this->memberProfileModel->getValidationRules();
        $rules          = array_merge($memberRules, $profileRules); // Gabungkan rules

        // Ambil juga pesan error kustom (Bahasa Indonesia)
        $memberMessages = $this->memberModel->getValidationMessages();
        $profileMessages = $this->memberProfileModel->getValidationMessages();
        $messages       = array_merge($memberMessages, $profileMessages); // Gabungkan pesan

        // Jalankan validasi menggunakan rules dan messages dari Model
        if (! $this->validate($rules, $messages)) {
            /*  return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $this->validator->getErrors() // Kirim error validasi
            ])->setStatusCode(400); */
            return json_fail('Validasi gagal.', $this->validator->getErrors(), 400);
        }

        // 4. Siapkan Data (Sama seperti kode Anda sebelumnya)
        $newWhatsapp = $this->request->getPost('whatsapp');
        $oldWhatsapp = $this->session->get('auth.no_whatsapp');

        // Data untuk tabel 'members'
        $membersData = [
            'fullname' => $this->request->getPost('fullname'),
            'no_whatsapp' => $newWhatsapp,
        ];

        // Aturan No. 6: Jika no_whatsapp berubah, reset verifikasi
        if ($newWhatsapp !== $oldWhatsapp) {
            $membersData['whatsapp_verified_at'] = null;
        }

        // Aturan No. 5: Hanya tambahkan password jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $membersData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        // Data untuk tabel 'members_profile'
        $profileData = [
            'gender'     => $this->request->getPost('gender'),
            'dob'        => $this->request->getPost('dob'),
            'pob'        => $this->request->getPost('pob'),
            'marital'    => $this->request->getPost('marital'),
            'nik'        => $this->request->getPost('nik'),
            'alamat_ktp' => $this->request->getPost('alamat_ktp'),
            'agama'      => $this->request->getPost('agama'),
            'suku_bangsa' => $this->request->getPost('suku_bangsa'),
            'pendidikan_akhir' => $this->request->getPost('pendidikan_akhir'),
            'gelar_depan' => $this->request->getPost('gelar_depan'),
            'gelar_belakang' => $this->request->getPost('gelar_belakang'),
            'no_passport' => $this->request->getPost('no_passport'),
            'kewarganegaraan' => $this->request->getPost('kewarganegaraan'),
            'bahasa_ibu' => $this->request->getPost('bahasa_ibu'),
            'jumlah_anak' => $this->request->getPost('jumlah_anak'),
        ];

        // 5. Handle File Upload 'foto' (Aturan No. 4)
        $fotoFile = $this->request->getFile('photo');
        $existingProfile = $this->memberProfileModel->where('members_id', $userId)->first();
        $uploadPath = FCPATH . 'uploads/profile_photos';

        if ($fotoFile && $fotoFile->isValid() && !$fotoFile->hasMoved()) {
            // Ada file baru diupload
            $newName = $fotoFile->getRandomName();

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true); // Buat folder jika belum ada
            }

            if ($fotoFile->move($uploadPath, $newName)) {
                $profileData['photo'] = $newName; // Simpan nama file baru

                // Hapus foto lama jika ada
                if ($existingProfile && !empty($existingProfile['photo'])) {
                    $oldPhotoPath = $uploadPath . '/' . $existingProfile['photo'];
                    if (file_exists($oldPhotoPath)) {
                        @unlink($oldPhotoPath);
                    }
                }
            } else {
                /* return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal mengupload foto: ' . $fotoFile->getErrorString()
                ])->setStatusCode(500); */
                json_fail('Gagal mengupload foto: ' . $fotoFile->getErrorString(), [], 500);
            }
        } else {
            // Tidak ada file baru, foto tidak diupdate (aturan No. 4)
            // Tidak perlu melakukan apa-apa, $profileData['photo'] tidak diset,
            // sehingga DB tidak akan diupdate field fotonya.
        }

        // 6. Jalankan Database Transaction (Disarankan)
        $db = \Config\Database::connect();
        $db->transStart();

        // Update tabel 'members'
        $this->memberModel->update($userId, $membersData);

        // Update atau Insert tabel 'members_profile'
        if ($existingProfile) {
            // User sudah punya profile, UPDATE
            $this->memberProfileModel->where('members_id', $userId)->set($profileData)->update();
        } else {
            // User belum punya profile, INSERT
            $profileData['members_id'] = $userId; // Tambahkan ID member
            $this->memberProfileModel->insert($profileData);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return json_fail('Gagal memperbarui data.', [], 500);
        } else {
            // PERBAIKAN: Update session setelah sukses
            $this->session->set('auth.fullname', $membersData['fullname']);
            $this->session->set('auth.no_whatsapp', $membersData['no_whatsapp']);
            if (isset($membersData['whatsapp_verified_at'])) {
                $this->session->set('auth.whatsapp_verified', null);
            }

            return json_ok([], 'Data Berhasil Diupdate');
        }
    }
}

/* location : web\app\Modules\Members\Controllers\MemberProfileController.php */