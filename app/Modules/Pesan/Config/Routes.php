<?php

namespace App\Modules\Pesan\Config;

$routes->group('pesan', ['namespace' => 'App\Modules\Pesan\Controllers'], function ($routes) {
    $routes->get('/', 'PesanController::index');
});