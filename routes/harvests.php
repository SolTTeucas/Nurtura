<?php

use App\Http\Controllers\HarvestController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('backend')->group(function () {
    Route::get('/harvests', [HarvestController::class, 'index']);
    Route::post('/harvests', [HarvestController::class, 'store']);
    Route::get('/harvests/{id}', [HarvestController::class, 'show']);
    Route::put('/harvests/{id}', [HarvestController::class, 'update']);
    Route::delete('/harvests/{id}', [HarvestController::class, 'destroy']);

    Route::get('/sales', [SaleController::class, 'index']);
    Route::post('/harvests/{harvestId}/sales', [SaleController::class, 'store']);
    Route::put('/sales/{id}', [SaleController::class, 'update']);
    Route::delete('/sales/{id}', [SaleController::class, 'destroy']);
});