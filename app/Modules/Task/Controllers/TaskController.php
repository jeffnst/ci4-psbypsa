<?php

namespace App\Modules\Task\Controllers;

use App\Controllers\BaseController;

class TaskController extends BaseController
{
    public function index()
    {
        return view('App\Modules\Task\Views\index');
    }
}
