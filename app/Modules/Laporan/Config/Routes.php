<?php

namespace App\Modules\Laporan\Config;

$routes->group('laporan', ['namespace' => 'App\Modules\Laporan\Controllers'], function ($routes) {
    $routes->get('/', 'LaporanController::index');
});