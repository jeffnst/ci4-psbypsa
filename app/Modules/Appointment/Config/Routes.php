<?php

namespace App\Modules\Appointment\Config;

$routes->group('appointment', ['namespace' => 'App\Modules\Appointment\Controllers'], function ($routes) {
    $routes->get('/', 'AppointmentController::index');
});