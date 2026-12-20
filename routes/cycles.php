<?php

use App\Http\Controllers\PlantingCycleController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('backend')->group(function () {
    Route::post('/farms/{farmId}/cycles', [PlantingCycleController::class, 'store']);
    Route::get('/planting-cycles/{id}', [PlantingCycleController::class, 'show']);
    Route::put('/planting-cycles/{id}', [PlantingCycleController::class, 'update']);
    Route::delete('/planting-cycles/{id}', [PlantingCycleController::class, 'destroy']);
});