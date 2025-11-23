<?php
namespace App\Modules\Login\Controllers;

use App\Controllers\BaseController;

class RegisterClientController extends BaseController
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
}
/* location : web\app\Modules\Login\Controllers\RegisterClientController.php */