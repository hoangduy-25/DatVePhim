<?php

namespace App\Console\Commands;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Console\Command;

class ReleaseExpiredBookings extends Command
{
    protected $signature = 'bookings:release-expired';

    protected $description = 'Giải phóng các đơn đặt vé tạm giữ ghế đã quá thời hạn hold_expires_at';

    public function handle(): int
    {
        $released = Booking::query()
            ->where('status', BookingStatus::Pending->value)
            ->whereNotNull('hold_expires_at')
            ->where('hold_expires_at', '<=', now())
            ->update(['status' => BookingStatus::Expired->value]);

        $this->info("Đã giải phóng {$released} đơn đặt vé quá hạn giữ ghế.");

        return self::SUCCESS;
    }
}
