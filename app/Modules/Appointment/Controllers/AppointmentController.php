<?php

namespace App\Modules\Appointment\Controllers;

use App\Controllers\BaseController;

class AppointmentController extends BaseController
{
    public function index()
    {
        return view('Appointment\index');
    }
}
