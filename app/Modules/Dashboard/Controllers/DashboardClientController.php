<?php
namespace App\Modules\Dashboard\Controllers;

use App\Controllers\BaseController;

class DashboardClientController extends BaseController
{
    public function index()
    {
        return view('Dashboard\client\index');
    }
}
