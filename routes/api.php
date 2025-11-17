<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuartierController;
use App\Http\Controllers\SignalementController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/quartiers', [QuartierController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('signalements', SignalementController::class)->except(['update', 'destroy']);

    Route::get('/interventions', [InterventionController::class, 'index']);
    Route::get('/interventions/{id}', [InterventionController::class, 'show']);

    // Gestion utilisateurs/quartiers par brigade ou responsable
    Route::middleware('role:brigade,responsable')->group(function () {
        Route::apiResource('users', UserController::class)->except(['destroy']);
        Route::apiResource('quartiers', QuartierController::class)->except(['index']);
    });

    //  Brigade : création et validation
    Route::middleware('role:brigade')->group(function () {
        Route::post('/interventions', [InterventionController::class, 'store']);
        Route::put('/interventions/{id}/validation', [InterventionController::class, 'updateValidation']);
    });

    // Responsable : ajout de preuve
    Route::middleware('role:responsable')->group(function () {
        Route::post('/interventions/{id}/preuve', [InterventionController::class, 'addPreuve']);
    });
});
