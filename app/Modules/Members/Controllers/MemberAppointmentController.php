<?php
namespace App\Modules\Members\Controllers;

use App\Controllers\BaseController;

class MemberAppointmentController extends BaseController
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
        return view('layouts/coming_soon', [
            'title' => 'Page Title',
        ]);
    }
}
/* location : web\app\Modules\Members\Controllers\MemberAppointmentController.php */