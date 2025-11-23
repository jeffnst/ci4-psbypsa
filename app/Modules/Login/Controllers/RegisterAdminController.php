<?php
namespace App\Modules\Login\Controllers;

use App\Controllers\BaseController;

class RegisterAdminController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
        helper(['form','text']);
        $this->session = session();
    }

    public function index()
    {
        return view('folder/view', [
            'title' => 'Page Title',
        ]);
    }

    public function register(){
        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $nowa = $this->request->getPost('no_wa');
    }
}
/* location : web\app\Modules\Login\Controllers\RegisterAdminController.php */