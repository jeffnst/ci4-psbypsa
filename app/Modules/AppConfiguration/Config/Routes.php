<?php

namespace App\Modules\AppConfiguration\Config;

$routes->group('appconfiguration', ['namespace' => 'App\Modules\AppConfiguration\Controllers'], function ($routes) {
    $routes->get('/', 'AppConfigurationController::index');
});