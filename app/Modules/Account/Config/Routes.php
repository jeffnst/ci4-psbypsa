<?php

namespace App\Modules\Account\Config;

$routes->group('account', ['namespace' => 'App\Modules\Account\Controllers'], function ($routes) {
    $routes->get('/', 'AccountController::index');
});