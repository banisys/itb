<?php

namespace App\Lib\Routes;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SwaggerController;

/**
 * Class RouteWebSwagger
 * @package App\Lib\Routes
 * February 24, 2024
 */
class RouteWebSwagger
{

    /**
     * @return void
     */
    public static function init(): void
    {
        Route::group(['middleware' => ['auth:web'], 'prefix' => 'swagger', 'as' => 'swagger.'], function () {
            Route::get('/app', [SwaggerController::class, 'app']);
            Route::get('/remote-panel', [SwaggerController::class, 'remotePanel']);

            Route::get('/app-api.yaml', [SwaggerController::class, 'appYaml']);
            Route::get('/remote-panel-api.yaml', [SwaggerController::class, 'remotePanelYaml']);
        });
    }

}
