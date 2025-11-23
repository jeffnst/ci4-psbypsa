<?php
namespace App\Modules\Login\Controllers;

use App\Controllers\BaseController;
use App\Modules\Login\Models\AdminUserModel;
use Config\Services;
use Ramsey\Uuid\Uuid;

class LoginAdminController extends BaseController
{
    public function index()
    {
        //return view('login/admin');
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
        return view('Login\admin\admin_login',[
            'title' => 'Login Admin',
            'errorMessage' => $errorMessage,
        ]);
    }

    public function attempt()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['code'=>405,'message'=>'AJAX only']);
        }

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[4]',
        ];
        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON(['code'=>422,'errors'=>$this->validator->getErrors()]);
        }

        $email = $this->request->getPost('email');
        $pass  = $this->request->getPost('password');

        $model = new AdminUserModel();
        $user  = $model->where('status_user','active')->where('email',$email)->first();

        if (!$user || empty($user['password'])) {
            return $this->response->setStatusCode(401)->setJSON(['code'=>401,'message'=>'Akun tidak ditemukan']);
        }
        
        if (!$user || !password_verify($pass, $user['password'])) {
            // Pesan error umum lebih aman untuk mencegah user enumeration
            return $this->response->setStatusCode(401)->setJSON(['code' => 401, 'message' => 'Email atau password salah.']);
        }

        /* $encrypter = Services::encrypter();
        try {
            $storedPlain = $encrypter->decrypt(base64_decode($user['password']));
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON(['code'=>500,'message'=>'Password decode error']);
        }

        if ($storedPlain !== $pass) {
            return $this->response->setStatusCode(401)->setJSON(['code'=>401,'message'=>'Kredensial salah']);
        } */

        // set minimal session
        session()->set([
            'auth' => [
                'guard'     => 'admin',
                'id'        => $user['id'],
                'uuid'      => $user['uuid'],
                'fullname'  => $user['fullname'],
                'level'     => $user['level'],
                'logged_in' => true,
                'logged_with'=> 'form',
                'email_verified'=>$user['email_verified_at'] ? true : false,
                'whatsapp_verified'=>$user['whatsapp_verified_at'] ? true : false,
            ]
        ]);

        return $this->response->setJSON([
            'code'=>200,
            'message'=>'Login Berhasil',
            'redirect'=> site_url('dashboard/admin')
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login-admin'));
    }

    // helper sementara untuk mendaftarkan admin manual (opsional)
    public function registerDummy()
    {
        $model = new AdminUserModel();
        $enc   = Services::encrypter();
        $model->insert([
            'uuid'        => Uuid::uuid4()->toString(),
            'fullname'    => 'Super Admin',
            'email'       => 'superadmin@siskolog.local',
            'password'    => base64_encode($enc->encrypt('Super@1234')),
            'no_whatsapp' => '628111111111',
            'status'      => 'active',
        ]);
        return 'OK';
    }
}
