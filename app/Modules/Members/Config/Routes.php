<?php

namespace App\Modules\Members\Config;

$routes->group('members', ['namespace' => 'App\Modules\Members\Controllers'], function ($routes) {
    $routes->get('/', 'MembersController::index');
});