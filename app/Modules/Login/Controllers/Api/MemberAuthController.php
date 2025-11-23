<?php
namespace App\Modules\Login\Controllers\Api;

use App\Controllers\BaseController;
use App\Modules\Login\Models\MemberModel;
use CodeIgniter\HTTP\ResponseInterface;

class MemberAuthController extends BaseController
{
    protected $format = 'json';

    private function encryptPassword(string $plain): string
    {
        // store as Base64 of raw cipher text
        return base64_encode(service('encrypter')->encrypt($plain));
    }

    private function decryptPassword(string $encrypted): string
    {
        return service('encrypter')->decrypt(base64_decode($encrypted));
    }

    public function login()
    {
        $rules = [ 'email' => 'required|valid_email', 'password' => 'required|min_length[1]' ];
        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                ->setJSON(['status' => 'error', 'message' => $this->validator->getErrors()]);
        }

        $email = (string) $this->request->getPost('email');
        $password   = (string) $this->request->getPost('password');

        $model  = new MemberModel();
        $member = $model->where('email', $email)->first();

        if (! $member) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)
                ->setJSON(['status' => 'fail', 'message' => 'User tidak ditemukan']);
        }

        try {
            $storedPass = $this->decryptPassword($member['password_enc']);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)
                ->setJSON(['status' => 'fail', 'message' => 'Kredensial tidak valid']);
        }

        if ($storedPass !== $password) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)
                ->setJSON(['status' => 'fail', 'message' => 'Password salah']);
        }

        session()->set('member', [
            'id'        => $member['id'],
            'uuid'      => $member['uuid'],
            'name'      => $member['name'],
            'email'     => $member['email'],
            'client_id' => $member['client_id'],
            'logged_in' => true,
        ]);

        return $this->response->setJSON(['status' => 'ok', 'message' => 'Login berhasil']);
    }

    public function register()
    {
        $rules = [
            'name'       => 'required|min_length[3]',
            'whatsapp'  => 'min_length[3]|is_unique[members.whatsapp]',
            'email'      => 'required|valid_email|is_unique[members.email]',
            'password'   => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                ->setJSON(['status'=>'false','message'=>$this->validator->getErrors()]);
        }

        $model = new MemberModel();
        $data = [
            'uuid'          => service('uuid')->uuid4()->toString(),
            'name'          => (string) $this->request->getPost('name'),
            'whatsapp'     => (string) $this->request->getPost('whatsapp'),
            'email'         => strtolower((string) $this->request->getPost('email')),
            'password_enc'  => $this->encryptPassword((string) $this->request->getPost('password')),
            'status'        => 'active',
        ];

        $id = $model->insert($data);
        return $this->response->setStatusCode(ResponseInterface::HTTP_CREATED)
            ->setJSON(['status'=>'true','message'=>'Pendaftaran berhasil','id'=>$id]);
    }
}
