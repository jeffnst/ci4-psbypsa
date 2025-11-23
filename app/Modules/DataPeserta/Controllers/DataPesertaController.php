<?php

namespace App\Modules\DataPeserta\Controllers;

use App\Controllers\BaseController;

class DataPesertaController extends BaseController
{
    public function index()
    {
        return view('App\Modules\DataPeserta\Views\index');
    }
}
