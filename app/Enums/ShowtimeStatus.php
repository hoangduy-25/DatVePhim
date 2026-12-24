<?php

namespace App\Enums;

enum ShowtimeStatus: string
{
    case Scheduled = 'scheduled';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'Sắp / Đang mở bán',
            self::Cancelled => 'Đã hủy',
            self::Completed => 'Đã chiếu xong',
        };
    }
}
