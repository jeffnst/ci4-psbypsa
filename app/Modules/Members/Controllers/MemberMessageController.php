<?php
namespace App\Modules\Members\Controllers;

use App\Controllers\BaseController;

class MemberMessageController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
        
        $this->session = session();
    }

    public function index()
    {
        return view('layouts/coming_soon');
    }
}
/* location : web\app\Modules\Members\Controllers\MemberMessageController.php */