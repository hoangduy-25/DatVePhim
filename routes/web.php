<?php

use App\Http\Controllers\DemoAdminController;
use App\Http\Controllers\DemoCustomerController;
use Illuminate\Support\Facades\Route;

// Customer UI Demo Routes (UC-01 -> UC-25)
Route::get('/', [DemoCustomerController::class, 'home'])->name('home');
Route::get('/movies', [DemoCustomerController::class, 'movies'])->name('movies.index');
Route::get('/movies/{slug}', [DemoCustomerController::class, 'movieDetail'])->name('movies.show');
Route::get('/booking/{showtimeId?}', [DemoCustomerController::class, 'booking'])->name('bookings.create');
Route::get('/my-bookings', [DemoCustomerController::class, 'myBookings'])->name('bookings.index');
Route::get('/profile', [DemoCustomerController::class, 'profile'])->name('profile.index');

// Auth UI Demo Routes (UC-01 -> UC-03)
Route::get('/login', [DemoCustomerController::class, 'login'])->name('login');
Route::get('/register', [DemoCustomerController::class, 'register'])->name('register');
Route::get('/forgot-password', [DemoCustomerController::class, 'forgotPassword'])->name('password.request');

// Admin UI Demo Routes (UC-26 -> UC-57)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DemoAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/movies', [DemoAdminController::class, 'movies'])->name('movies.index');
    Route::get('/cinemas', [DemoAdminController::class, 'cinemas'])->name('cinemas.index');
    Route::get('/showtimes', [DemoAdminController::class, 'showtimes'])->name('showtimes.index');
    Route::get('/combos', [DemoAdminController::class, 'combos'])->name('combos.index');
    Route::get('/promotions', [DemoAdminController::class, 'promotions'])->name('promotions.index');
    Route::get('/bookings', [DemoAdminController::class, 'bookings'])->name('bookings.index');
});
