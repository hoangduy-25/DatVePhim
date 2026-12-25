<?php

use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('layouts.admin'))->name('dashboard');
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');
    Route::put('/movies/{movie}', [MovieController::class, 'update'])->name('movies.update');
    Route::patch('/movies/{movie}/status', [MovieController::class, 'toggleStatus'])->name('movies.toggle-status');
    Route::get('/combos', fn () => view('admin.combos'))->name('combos');
    Route::get('/promotions', fn () => view('admin.promotions'))->name('promotions');
});
    