<?php

use App\Http\Controllers\Api\MovieController as ApiMovieController;
use App\Http\Controllers\Api\ShowtimeController as ApiShowtimeController;
use Illuminate\Support\Facades\Route;

Route::get('/movies/{movie}/trailer', [ApiMovieController::class, 'trailer'])->name('api.movies.trailer');

Route::get('/movies/{movie}/showtimes', [ApiShowtimeController::class, 'index'])->name('api.movies.showtimes');
Route::get('/showtimes', [ApiShowtimeController::class, 'index'])->name('api.showtimes.index');
