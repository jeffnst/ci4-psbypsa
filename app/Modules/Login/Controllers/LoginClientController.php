<?php
namespace App\Modules\Login\Controllers;

use App\Controllers\BaseController;
use App\Modules\Login\Models\ClientModel;
use Config\Services;

class LoginClientController extends BaseController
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
        
        return view('Login\client\client_login');
    }

    public function attempt()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['code'=>405,'message'=>'AJAX only']);
        }

        $rules = ['email'=>'required|valid_email','password'=>'required|min_length[4]'];
        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON(['code'=>422,'errors'=>$this->validator->getErrors()]);
        }

        $email = $this->request->getPost('email');
        $pass  = $this->request->getPost('password');

        $model  = new ClientModel();
        $client = $model->where('status_client','active')->where('email',$email)->first();
        if (!$client || empty($client['password'])) {
            return $this->response->setStatusCode(401)->setJSON(['code'=>401,'message'=>'Akun tidak ditemukan']);
        }
        if (!$client || !password_verify($pass, $client['password'])) {
            // Pesan error umum lebih aman untuk mencegah user enumeration
            return $this->response->setStatusCode(401)->setJSON(['code' => 401, 'message' => 'Email atau password salah.']);
        }

       /*  $enc = \Config\Services::encrypter();
        try { $stored = $enc->decrypt(base64_decode($client['password'])); }
        catch (\Throwable $e) { return $this->response->setStatusCode(500)->setJSON(['code'=>500,'message'=>'Password decode error']); }

        if ($stored !== $pass) {
            return $this->response->setStatusCode(401)->setJSON(['code'=>401,'message'=>'Kredensial salah']);
        } */

        session()->set(
            ['auth'=>[
            'guard'=>'client',
            'id'=>$client['id'],
            'uuid'=>$client['uuid'],
            'fullname'=>$client['fullname'],
            'logged_in'=>true,
            'logged_with'=> 'form',
            'email_verified'=>$client['email_verified_at'] ? true : false,
            'whatsapp_verified'=>$client['whatsapp_verified_at'] ? true : false,
        ]]);

        return $this->response->setJSON(['code'=>200,'message'=>'Login OK','redirect'=>site_url('dashboard/client')]);
    }


 public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login-client'));
    }
}