<?php

namespace App\Modules\Pesan\Controllers;

use App\Controllers\BaseController;

class WaController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {

        $this->session = session();
    }

    public function index()
    {
        return view('folder/view', [
            'title' => 'Page Title',
        ]);
    }
}
/* location : web\app\Modules\Pesan\Controllers\WaController.php */