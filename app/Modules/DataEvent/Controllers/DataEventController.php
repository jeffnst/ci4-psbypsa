<?php

namespace App\Modules\DataEvent\Controllers;

use App\Controllers\BaseController;

class DataEventController extends BaseController
{
    public function index()
    {
        return view('App\Modules\DataEvent\Views\index');
    }
}
