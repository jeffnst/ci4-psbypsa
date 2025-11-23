<?php

namespace App\Modules\DataTest\Controllers;

use App\Controllers\BaseController;

class DataTestController extends BaseController
{
    public function index()
    {
        return view('DataTest\daftarTestView');
    }
}
