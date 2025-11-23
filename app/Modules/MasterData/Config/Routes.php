<?php

namespace App\Modules\MasterData\Config;

$routes->group('masterdata', ['namespace' => 'App\Modules\MasterData\Controllers'], function ($routes) {
    $routes->get('/', 'MasterDataController::index');
});