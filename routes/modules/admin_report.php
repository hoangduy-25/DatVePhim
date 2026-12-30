<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\TicketCheckInController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\ReportController;

// Khách hàng: UC-16, UC-17, UC-18
Route::middleware(['auth'])->prefix('bookings')->name('customer.bookings.')->group(function () {
    Route::get('/', [CustomerBookingController::class, 'index'])->name('index');
    Route::get('/{booking}', [CustomerBookingController::class, 'show'])->name('show');
    Route::post('/{booking}/refund', [CustomerBookingController::class, 'requestRefund'])->name('refund');
});

// Quản lý (Admin): UC-52 -> UC-57
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // UC-52: Quản lý đơn vé
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');

    // UC-53: Soát mã QR
    Route::get('/checkin', [TicketCheckInController::class, 'index'])->name('checkin.index');
    Route::post('/checkin/verify', [TicketCheckInController::class, 'verifyQr'])->name('checkin.verify');

    // UC-54: Duyệt yêu cầu hoàn tiền
    Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
    Route::post('/refunds/{refundRequest}/process', [RefundController::class, 'process'])->name('refunds.process');

    // UC-55, UC-56, UC-57: Thống kê & Xuất Excel
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/revenue-time', [ReportController::class, 'revenueByTime'])->name('revenue.time');
        Route::get('/revenue-entity', [ReportController::class, 'revenueByEntity'])->name('revenue.entity');
        Route::get('/export-excel', [ReportController::class, 'exportExcel'])->name('export');
    });
});