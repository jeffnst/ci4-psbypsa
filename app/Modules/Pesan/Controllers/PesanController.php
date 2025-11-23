<?php

namespace App\Modules\Pesan\Controllers;

use App\Controllers\BaseController;

class PesanController extends BaseController
{
    public function index()
    {
        return view('App\Modules\Pesan\Views\index');
    }
}
