<?php

namespace App\Modules\DataEvent\Config;

$routes->group('dataevent', ['namespace' => 'App\Modules\DataEvent\Controllers'], function ($routes) {
    $routes->get('/', 'DataEventController::index');
});