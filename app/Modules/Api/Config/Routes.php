<?php

namespace App\Modules\Api\Config;

$routes->group('api', ['namespace' => 'App\Modules\Api\Controllers'], function ($routes) {
    $routes->get('/', 'ApiController::index');
});