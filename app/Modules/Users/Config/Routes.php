<?php

namespace App\Modules\Users\Config;

$routes->group('users', ['namespace' => 'App\Modules\Users\Controllers'], function ($routes) {
    $routes->get('/', 'UsersController::index');
});