<?php

namespace App\Modules\AppConfiguration\Controllers;

use App\Controllers\BaseController;

class AppConfigurationController extends BaseController
{
    public function index()
    {
        return view('App\Modules\AppConfiguration\Views\index');
    }
}
