<?php

namespace App\Modules\Api\Controllers;

use App\Controllers\BaseController;

class ApiController extends BaseController
{
    public function index()
    {
        return view('App\Modules\Api\Views\index');
    }
}
