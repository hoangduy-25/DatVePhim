<?php

use App\Http\Controllers\Admin\CinemaController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\SeatController;
use App\Http\Controllers\Admin\ShowtimeController;
use App\Http\Controllers\Admin\ShowtimePriceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        // UC-31 -> UC-33: Quản lý cụm rạp
        Route::get('/cinemas', [CinemaController::class, 'index'])->name('cinemas.index');
        Route::post('/cinemas', [CinemaController::class, 'store'])->name('cinemas.store');
        Route::put('/cinemas/{cinema}', [CinemaController::class, 'update'])->name('cinemas.update');
        Route::delete('/cinemas/{cinema}', [CinemaController::class, 'destroy'])->name('cinemas.destroy');

        // UC-34 -> UC-36: Quản lý phòng chiếu theo cụm rạp
        Route::get('/cinemas/{cinema}/rooms', [RoomController::class, 'index'])->name('rooms.index');
        Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
        Route::put('/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');

        // UC-37 -> UC-39: Quản lý sơ đồ ghế phòng chiếu
        Route::get('/rooms/{room}/seats', [SeatController::class, 'index'])->name('seats.index');
        Route::post('/rooms/{room}/seats/generate', [SeatController::class, 'generateLayout'])->name('seats.generate');
        Route::put('/rooms/{room}/seats/types', [SeatController::class, 'updateSeatTypes'])->name('seats.update-types');
        Route::patch('/seats/{seat}/toggle-broken', [SeatController::class, 'toggleBrokenStatus'])->name('seats.toggle-broken');

        // UC-40, UC-41, UC-43, UC-44: Quản lý lịch chiếu
        Route::get('/showtimes', [ShowtimeController::class, 'index'])->name('showtimes.index');
        Route::post('/showtimes', [ShowtimeController::class, 'store'])->name('showtimes.store');
        Route::put('/showtimes/{showtime}', [ShowtimeController::class, 'update'])->name('showtimes.update');
        Route::post('/showtimes/{showtime}/cancel', [ShowtimeController::class, 'cancel'])->name('showtimes.cancel');

        // UC-42: Thiết lập giá vé theo loại ghế cho suất chiếu
        Route::put('/showtimes/{showtime}/prices', [ShowtimePriceController::class, 'update'])->name('showtimes.prices.update');
    });
