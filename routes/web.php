<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\HarvestPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // FARM PAGES
    Route::get('/farms/create', function () {
        return view('farms.create');
    })->name('farms.create');

    Route::get('/farms', [FarmController::class, 'index'])
        ->name('farms.index');

    Route::get('/farms/{id}', [FarmController::class, 'show'])
        ->name('farms.show');

    // EXPENSE PAGES
    Route::get('/expenses', [ExpenseController::class, 'index'])
        ->name('expenses.index');

    Route::get('/expenses/create', [ExpenseController::class, 'create'])
        ->name('expenses.create');

    Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])
        ->name('expenses.edit');

    // HARVEST PAGE
    Route::get('/harvests', [HarvestPageController::class, 'index'])
        ->name('harvests.index');

});

// AUTHENTICATION
require __DIR__.'/auth.php';

// BACKEND ROUTES
require __DIR__.'/farms.php';
require __DIR__.'/expenses.php';
require __DIR__.'/harvests.php';
require __DIR__.'/activities.php';
require __DIR__.'/cycles.php';
require __DIR__.'/dashboard.php';