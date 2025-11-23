<?php
namespace App\Modules\Api\Controllers;

use App\Controllers\BaseController;
use App\Modules\Login\Models\AdminUserModel;
use App\Modules\Login\Models\MemberModel;
use App\Modules\Login\Models\ClientModel;
use Config\Services;

class AuthController extends BaseController
{
    private function tryLogin($model, $email, $pass)
    {
        $rec = $model->where('status','active')->where('email',$email)->first();
        if (!$rec || empty($rec['password'])) return [false,'Akun tidak ditemukan'];
        $enc = Services::encrypter();
        try { $stored = $enc->decrypt(base64_decode($rec['password'])); }
        catch (\Throwable $e) { return [false,'Password decode error']; }
        if ($stored !== $pass) return [false,'Kredensial salah'];
        return [true,$rec];
    }

    public function loginAdmin()
    {
        $email = $this->request->getPost('email'); $pass = $this->request->getPost('password');
        if (!$email || !$pass) return $this->response->setStatusCode(422)->setJSON(['code'=>422,'message'=>'email & password wajib']);
        [$ok,$res] = $this->tryLogin(new AdminUserModel(), $email, $pass);
        if (!$ok) return $this->response->setStatusCode(401)->setJSON(['code'=>401,'message'=>$res]);
        $token = bin2hex(random_bytes(24));
        return $this->response->setJSON(['code'=>200,'token'=>$token,'user'=>['uuid'=>$res['uuid'],'fullname'=>$res['fullname'],'guard'=>'admin']]);
    }

    public function loginMember()
    {
        $email = $this->request->getPost('email'); $pass = $this->request->getPost('password');
        if (!$email || !$pass) return $this->response->setStatusCode(422)->setJSON(['code'=>422,'message'=>'email & password wajib']);
        [$ok,$res] = $this->tryLogin(new MemberModel(), $email, $pass);
        if (!$ok) return $this->response->setStatusCode(401)->setJSON(['code'=>401,'message'=>$res]);
        $token = bin2hex(random_bytes(24));
        return $this->response->setJSON(['code'=>200,'token'=>$token,'user'=>['uuid'=>$res['uuid'],'fullname'=>$res['fullname'],'guard'=>'member']]);
    }

    public function loginClient()
    {
        $email = $this->request->getPost('email'); $pass = $this->request->getPost('password');
        if (!$email || !$pass) return $this->response->setStatusCode(422)->setJSON(['code'=>422,'message'=>'email & password wajib']);
        [$ok,$res] = $this->tryLogin(new ClientModel(), $email, $pass);
        if (!$ok) return $this->response->setStatusCode(401)->setJSON(['code'=>401,'message'=>$res]);
        $token = bin2hex(random_bytes(24));
        return $this->response->setJSON(['code'=>200,'token'=>$token,'user'=>['uuid'=>$res['uuid'],'fullname'=>$res['fullname'],'guard'=>'client']]);
    }
}

