<?php
namespace App\Modules\AppLog\Controllers;

use App\Controllers\BaseController;

class WaLogController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
       
    }

    public function index()
    {
            return view('AppLog\aktifitas_wa');
    }
}
/* location : web\app\Modules\AppLog\Controllers\WaLogController.php */