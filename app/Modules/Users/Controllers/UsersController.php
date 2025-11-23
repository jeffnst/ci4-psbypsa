<?php

namespace App\Modules\Users\Controllers;

use App\Controllers\BaseController;

class UsersController extends BaseController
{
    public function index()
    {
        return view('App\Modules\Users\Views\index');
    }
}
