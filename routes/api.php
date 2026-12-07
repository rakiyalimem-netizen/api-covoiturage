<?php

use App\Http\Controllers\Api\TrajetController;
use App\Http\Controllers\Api\VilleDepartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function (): void {
    Route::apiResource('trajets', TrajetController::class)->only(['index', 'show']);
    Route::apiResource('villes-depart', VilleDepartController::class)
        ->parameters(['villes-depart' => 'villeDepart'])
        ->only(['index', 'show']);
});
