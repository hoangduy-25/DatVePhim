<?php

namespace App\Enums;

enum SeatType: string
{
    case Standard = 'standard';
    case Vip = 'vip';
    case Couple = 'couple';

    public function label(): string
    {
        return match ($this) {
            self::Standard => 'Ghế thường',
            self::Vip => 'Ghế VIP',
            self::Couple => 'Ghế đôi',
        };
    }
}
