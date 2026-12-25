<?php

use App\Http\Controllers\DemoAdminController;
use App\Http\Controllers\DemoCustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DemoCustomerController::class, 'home'])->name('home');
Route::get('/movies', [DemoCustomerController::class, 'movies'])->name('movies.index');
Route::get('/movies/{slug}', [DemoCustomerController::class, 'movieDetail'])->name('movies.show');
Route::get('/booking/{showtimeId?}', [DemoCustomerController::class, 'booking'])->name('bookings.create');
Route::get('/my-bookings', [DemoCustomerController::class, 'myBookings'])->name('bookings.index');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DemoAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/movies', [DemoAdminController::class, 'movies'])->name('movies.index');
    // Route::get('/cinemas', [DemoAdminController::class, 'cinemas'])->name('cinemas.index');
    // Route::get('/showtimes', [DemoAdminController::class, 'showtimes'])->name('showtimes.index');
    Route::get('/combos', [DemoAdminController::class, 'combos'])->name('combos.index');
    Route::get('/promotions', [DemoAdminController::class, 'promotions'])->name('promotions.index');
    Route::get('/bookings', [DemoAdminController::class, 'bookings'])->name('bookings.index');
});

foreach (glob(__DIR__.'/modules/*.php') ?: [] as $moduleRouteFile) {
    require $moduleRouteFile;
}
