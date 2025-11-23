<?php
namespace App\Modules\DataEvent\Controllers;

use App\Controllers\BaseController;

class LaporanEventController extends BaseController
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
       return view('DataEvent\laporanEventView');
    }
}
/* location : web\app\Modules\DataEvent\Controllers\LaporanEventController.php */