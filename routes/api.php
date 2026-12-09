<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CompanyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\JobOfferController;
use App\Http\Controllers\Api\V1\ApplicationController;
use App\Http\Controllers\Api\V1\StatisticsController;
use App\Http\Controllers\Api\V1\CategoryController;

Route::prefix('v1')->group(function () {

    // Rutas públicas.
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1');
        });

    // Rutas protegidas.
    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('auth')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
        });

        Route::get('/me', [AuthController::class, 'me']);

        // Gestión de empresas.
        Route::apiResource('companies', CompanyController::class);

        // Gestión de ofertas laborales.
        Route::apiResource('job-offers', JobOfferController::class);

        Route::get(
            'job-offers/{jobOffer}/applications',
            [JobOfferController::class, 'applications']
        );

        // Gestión de postulaciones.
        Route::apiResource('applications', ApplicationController::class);

        // Estadísticas generales (solo administrador).
        Route::get('/statistics', [StatisticsController::class, 'index'])
            ->middleware('permission:statistics.view');

        // Gestión de categorías (solo administrador).
        Route::apiResource('categories', CategoryController::class);

    });

});
