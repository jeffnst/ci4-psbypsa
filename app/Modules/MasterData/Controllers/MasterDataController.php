<?php

namespace App\Modules\MasterData\Controllers;

use App\Controllers\BaseController;

class MasterDataController extends BaseController
{
    public function index()
    {
        return view('App\Modules\MasterData\Views\index');
    }
}
