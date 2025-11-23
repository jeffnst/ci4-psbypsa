<?php

namespace App\Modules\Login\Controllers;

use App\Controllers\BaseController;
use App\Modules\Login\Models\MemberModel;
use App\Modules\Members\Models\MemberProfileModel;
use Config\Services;

class LoginMemberController extends BaseController
{
    private function verifyTurnstile(string $token): bool
    {
        $secret = env('CF_TURNSTILE_SECRET_KEY');
        if (!$secret || !$token) return false;

        $client = service('curlrequest');
        $resp = $client->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'form_params' => [
                'secret'   => $secret,
                'response' => $token,
                'remoteip' => $this->request->getIPAddress(),
            ],
            'timeout' => 5,
        ]);
        $json = json_decode($resp->getBody(), true);
        return is_array($json) && ($json['success'] ?? false) === true;
    }
    public function index()
    {

        $error = $this->request->getGet('error');
        // Tentukan pesan yang ramah pengguna
        $errorMessage = null;
        if ($error) {
            switch ($error) {
                case 'not_registered':
                    $errorMessage = 'Email Anda belum terdaftar. Silakan hubungi administrator.';
                    break;
                case 'state':
                    $errorMessage = 'Sesi login Google tidak valid, coba ulangi.';
                    break;
                case 'token':
                    $errorMessage = 'Gagal mendapatkan token dari Google.';
                    break;
                default:
                    $errorMessage = 'Login gagal. Silakan coba lagi.';
            }
        }
        //return view('App\Modules\Login\Views\member\member_login');
        return view('Login\member\member_login', [
            'title' => 'Login Member',
            'errorMessage' => $errorMessage,
        ]);
    }

    public function attempt()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['code' => 405, 'message' => 'AJAX only']);
        }

        /* $turnstile = (string)$this->request->getPost('cf_turnstile_token');
        if (!$this->verifyTurnstile($turnstile)) {
            return $this->response->setStatusCode(422)->setJSON(['code'=>422,'errors'=>'Verifikasi recaptcha gagal.']);
        } */

        $rules = ['email' => 'required|valid_email', 'password' => 'required|min_length[4]'];
        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON(['code' => 422, 'errors' => $this->validator->getErrors()]);
        }

        $email = $this->request->getPost('email');
        $pass  = $this->request->getPost('password');

        $model  = new MemberModel();
        $member = $model->where('status_member', 'active')->where('email', $email)->first();
        if (!$member || empty($member['password'])) {
            return $this->response->setStatusCode(401)->setJSON(['code' => 401, 'message' => 'Akun tidak ditemukan']);
        }
        $profile = new MemberProfileModel();
        $profile = $profile->getMemberProfileByMemberID($member['id']);
        if ($profile) {
            $photo = $profile['photo'];
        } else {
            $photo = null;
        }
        $member['photo'] = $photo;

        /* $enc = Services::encrypter();
        try { $stored = $enc->decrypt(base64_decode($member['password'])); }
        catch (\Throwable $e) { return $this->response->setStatusCode(500)->setJSON(['code'=>500,'message'=>'Password decode error']); } */

        // Pengecekan digabung: jika member tidak ada ATAU password tidak cocok
        if (!$member || !password_verify($pass, $member['password'])) {
            // Pesan error umum lebih aman untuk mencegah user enumeration
            return $this->response->setStatusCode(401)->setJSON(['code' => 401, 'message' => 'Email atau password salah.']);
        }

        /* if ($stored !== $pass) {
            return $this->response->setStatusCode(401)->setJSON(['code'=>401,'message'=>'Kredensial salah']);
        } */

        session()->set(['auth' => [
            'guard' => 'member',
            'id' => $member['id'],
            'uuid' => $member['uuid'],
            'fullname' => $member['fullname'],
            'email' => $member['email'],
            'no_whatsapp' => $member['no_whatsapp'],
            'email_verified' => $member['email_verified_at'] ? true : false,
            'whatsapp_verified' => $member['whatsapp_verified_at'] ? true : false,
            'photo' => $member['photo'],
            'avatar' => $member['avatar_url'],
            'logged_in' => true,
            'logged_with' => 'form',
        ]]);

        return $this->response->setJSON(['code' => 200, 'message' => 'Login OK', 'redirect' => site_url('member/dashboard')]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login-member'));
    }
}
