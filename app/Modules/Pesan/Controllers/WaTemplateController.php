<?php

namespace App\Modules\Pesan\Controllers;

use App\Controllers\BaseController;

class WaTemplateController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
        helper(['form', 'text']);
        $this->session = session();
    }

    public function index()
    {
        return view('folder/view', [
            'title' => 'Page Title',
        ]);
    }
}
/* location : web\app\Modules\Pesan\Controllers\WaTemplateController.php */