<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => view('admin.index'))->name('dashboard');
    Route::get('/movies', fn () => view('admin.movies'))->name('movies');
    Route::get('/combos', fn () => view('admin.combos'))->name('combos');
    Route::get('/promotions', fn () => view('admin.promotions'))->name('promotions');
});
    