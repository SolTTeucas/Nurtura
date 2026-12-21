<?php

use App\Http\Controllers\PlantingCycleController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    // User-facing form.
    Route::get(
        '/farms/{farmId}/cycles/create',
        [PlantingCycleController::class, 'create']
    )->name('cycles.create');

    // Backend operations.
    Route::prefix('backend')->group(function () {

        Route::post(
            '/farms/{farmId}/cycles',
            [PlantingCycleController::class, 'store']
        );

        Route::get(
            '/planting-cycles/{id}',
            [PlantingCycleController::class, 'show']
        );

        Route::put(
            '/planting-cycles/{id}',
            [PlantingCycleController::class, 'update']
        );

        Route::delete(
            '/planting-cycles/{id}',
            [PlantingCycleController::class, 'destroy']
        );

    });
});
