<?php
namespace App\Modules\Dashboard\Controllers;

use App\Controllers\BaseController;

class DashboardMemberController extends BaseController
{
    public function index()
    {
        return view('Dashboard\member\index');
    }
}
