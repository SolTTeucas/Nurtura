<?php

use App\Http\Controllers\FarmController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('backend')->group(function () {
    Route::get('/farms', [FarmController::class, 'index']);
    Route::post('/farms', [FarmController::class, 'store']);
    Route::get('/farms/{id}', [FarmController::class, 'show']);
});