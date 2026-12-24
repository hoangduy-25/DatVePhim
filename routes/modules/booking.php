<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// UC-10 -> UC-15: Đặt vé, giữ ghế tạm thời, combo, mã khuyến mãi & thanh toán online
Route::middleware('auth')->group(function () {
    // UC-10: Chọn ngày chiếu, rạp & giờ chiếu
    Route::get('/booking', [BookingController::class, 'selectShowtime'])->name('bookings.create');
    Route::post('/booking/showtime', [BookingController::class, 'storeShowtimeSelection'])->name('bookings.select-showtime');

    // UC-11: Xem sơ đồ phòng chiếu (khớp route name bookings.seat-map từ ShowtimeResource của TV2)
    Route::get('/booking/showtimes/{showtime}/seats', [BookingController::class, 'showSeatMap'])->name('bookings.seat-map');

    // UC-12: Chọn & giữ ghế tạm thời
    Route::post('/booking/showtimes/{showtime}/hold-seats', [BookingController::class, 'holdSeats'])->name('bookings.hold-seats');

    // UC-13: Chọn combo bắp nước
    Route::get('/booking/{booking}/combos', [BookingController::class, 'showCombos'])->name('bookings.combos');
    Route::post('/booking/{booking}/combos', [BookingController::class, 'selectCombos'])->name('bookings.combos.store');

    // UC-14: Tóm tắt đơn & áp dụng/gỡ mã khuyến mãi
    Route::get('/booking/{booking}/summary', [BookingController::class, 'summary'])->name('bookings.summary');
    Route::post('/booking/{booking}/promotion', [BookingController::class, 'applyPromotion'])->name('bookings.promotion.apply');
    Route::delete('/booking/{booking}/promotion', [BookingController::class, 'removePromotion'])->name('bookings.promotion.remove');

    // UC-15: Khởi tạo thanh toán, cổng thanh toán mô phỏng, callback & kết quả
    Route::post('/booking/{booking}/pay', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/payment/{payment}/gateway', [PaymentController::class, 'gateway'])->name('payment.gateway');
    Route::match(['get', 'post'], '/payment/{payment}/callback', [PaymentController::class, 'callback'])->name('payment.callback');
    Route::get('/payment/{booking}/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/{booking}/failed', [PaymentController::class, 'failed'])->name('payment.failed');
});
