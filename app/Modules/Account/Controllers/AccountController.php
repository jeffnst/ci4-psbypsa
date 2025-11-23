<?php

namespace App\Modules\Account\Controllers;

use App\Controllers\BaseController;

class AccountController extends BaseController
{
    public function index()
    {
        return view('App\Modules\Account\Views\index');
    }
}
