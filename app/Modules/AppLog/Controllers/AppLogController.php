<?php

namespace App\Modules\AppLog\Controllers;

use App\Controllers\BaseController;

class AppLogController extends BaseController
{
    public function index()
    {
        return view('App\Modules\AppLog\Views\index');
    }
}
