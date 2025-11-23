<?php

namespace App\Modules\DataPsikolog\Config;

$routes->group('datapsikolog', ['namespace' => 'App\Modules\DataPsikolog\Controllers'], function ($routes) {
    $routes->get('/', 'DataPsikologController::index');
});