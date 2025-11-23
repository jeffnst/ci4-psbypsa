<?php

namespace App\Modules\Task\Config;

$routes->group('task', ['namespace' => 'App\Modules\Task\Controllers'], function ($routes) {
    $routes->get('/', 'TaskController::index');
});