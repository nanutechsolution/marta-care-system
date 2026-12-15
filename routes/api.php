<?php

use App\Http\Controllers\Api\PwaSyncController;
use Illuminate\Support\Facades\Route;

Route::prefix('pwa')->group(function (): void {
    Route::post('login', [PwaSyncController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('sync', [PwaSyncController::class, 'sync']);
        Route::post('photos', [PwaSyncController::class, 'uploadPhoto']);
        Route::get('assignments', [PwaSyncController::class, 'assignments']);
        Route::get('villages', [PwaSyncController::class, 'villages']);
    });
});
