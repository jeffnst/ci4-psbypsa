<?php

namespace App\Modules\Clients\Controllers;

use App\Controllers\BaseController;

class ClientsController extends BaseController
{
    public function index()
    {
        return view('App\Modules\Clients\Views\index');
    }
}
