<?php
namespace App\Modules\AppLog\Controllers;

use App\Controllers\BaseController;

class UserLogController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
        
    }

    public function index()
    {
            return view('AppLog\aktifitas_user');
    }
}
/* location : web\app\Modules\AppLog\Controllers\UserLogController.php */