<?php

namespace App\Modules\Clients\Config;

$routes->group('clients', ['namespace' => 'App\Modules\Clients\Controllers'], function ($routes) {
    $routes->get('/', 'ClientsController::index');
});