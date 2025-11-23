<?php

namespace App\Modules\DataPsikolog\Controllers;

use App\Controllers\BaseController;

class DataPsikologController extends BaseController
{
    public function index()
    {
        return view('App\Modules\DataPsikolog\Views\index');
    }
}
