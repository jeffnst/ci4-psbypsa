<?php

namespace App\Modules\DataPeserta\Config;

$routes->group('datapeserta', ['namespace' => 'App\Modules\DataPeserta\Controllers'], function ($routes) {
    $routes->get('/', 'DataPesertaController::index');
});