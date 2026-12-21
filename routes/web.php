<?php

// change reza
use App\Http\Controllers\FarmController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

//change reza
// Route::get('/farms', function () {
//     return view('farms.index');
// })->name('farms.index');

Route::get('/farms/create', function () {
    return view('farms.create');
})->name('farms.create');

//change reza
// Route::get('/farms/{id}', function ($id) {
//     return view('farms.show', ['farmId' => $id]);
// })->name('farms.show');

//change reza
Route::middleware('auth')->group(function () {
    Route::get('/farms', [FarmController::class, 'index'])
        ->name('farms.index');

    Route::get('/farms/{id}', [FarmController::class, 'show'])
        ->name('farms.show');
});

// EXPENSES
Route::get('/expenses', function () {
    return view('expenses.index');
})->name('expenses.index');

Route::get('/expenses/create', function () {
    return view('expenses.create');
})->name('expenses.create');

Route::get('/expenses/{id}/edit', function ($id) {
    return view('expenses.create', ['expenseId' => $id]);
})->name('expenses.edit');

// HARVESTS
// Route::get('/harvests', function () {
//     return view('harvests.index');
// })->name('harvests.index');
// HARVESTS
Route::get('/harvests', function () {
    return view('harvest.index');
})->name('harvests.index');


// AUTH (backend)
require __DIR__.'/auth.php';

// FARMS (backend)
require __DIR__.'/farms.php';

require __DIR__.'/expenses.php';

require __DIR__.'/harvests.php';

require __DIR__.'/activities.php';

require __DIR__.'/cycles.php';

require __DIR__.'/dashboard.php';