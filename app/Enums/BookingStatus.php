<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Chờ thanh toán',
            self::Paid => 'Đã thanh toán',
            self::Cancelled => 'Đã hủy',
            self::Refunded => 'Đã hoàn tiền',
            self::Expired => 'Hết hạn giữ ghế',
        };
    }
}
