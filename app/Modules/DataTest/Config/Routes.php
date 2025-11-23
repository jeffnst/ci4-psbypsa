<?php

namespace App\Modules\DataTest\Config;

$routes->group('datatest', ['namespace' => 'App\Modules\DataTest\Controllers'], function ($routes) {
    $routes->get('/', 'DataTestController::index');
});