
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::get('/farms', function () {
    return view('farms.index');
})->name('farms.index');

Route::get('/farms/create', function () {
    return view('farms.create');
})->name('farms.create');

Route::get('/farms/{id}', function ($id) {
    return view('farms.show', ['farmId' => $id]);
})->name('farms.show');

Route::get('/expenses', function () {
    return view('dashboard.index');
})->name('expenses.index');

Route::get('/harvests', function () {
    return view('dashboard.index');
})->name('harvests.index');
