<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OptionController;
use App\Http\Controllers\Api\TrajetController;
use App\Http\Controllers\Api\VilleDepartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::apiResource('trajets', TrajetController::class)->only(['index', 'show']);
    Route::apiResource('villes-depart', VilleDepartController::class)
        ->parameters(['villes-depart' => 'villeDepart'])
        ->only(['index', 'show']);
    Route::apiResource('options', OptionController::class)->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::apiResource('trajets', TrajetController::class)->except(['index', 'show']);
    });
});
