<?php
namespace App\Modules\DataTest\Controllers;

use App\Controllers\BaseController;

class DaftarTestController extends BaseController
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
        return view('DataTest\daftarTestView');
    }
}
/* location : web\app\Modules\DataTest\Controllers\DaftarTestController.php */