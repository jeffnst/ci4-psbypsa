<?php

namespace App\Modules\Dashboard\Config;

$routes->group('dashboard', ['namespace' => 'App\Modules\Dashboard\Controllers'], function ($routes) {
    $routes->get('/', 'DashboardController::index');
});