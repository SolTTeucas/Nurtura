<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('backend')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});
