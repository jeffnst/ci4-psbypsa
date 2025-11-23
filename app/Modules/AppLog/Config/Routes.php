<?php

namespace App\Modules\AppLog\Config;

$routes->group('applog', ['namespace' => 'App\Modules\AppLog\Controllers'], function ($routes) {
    $routes->get('/', 'AppLogController::index');
});