<?php

namespace App\Modules\Laporan\Controllers;

use App\Controllers\BaseController;

class LaporanController extends BaseController
{
    public function index()
    {
        return view('App\Modules\Laporan\Views\index');
    }
}
