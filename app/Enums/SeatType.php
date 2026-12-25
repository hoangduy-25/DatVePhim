<?php

namespace App\Enums;

enum SeatType: string
{
    case Standard = 'standard';
    case Vip = 'vip';
    case Couple = 'couple';
    case Aisle = 'aisle';

    public function label(): string
    {
        return match ($this) {
            self::Standard => 'Ghế thường',
            self::Vip => 'Ghế VIP',
            self::Couple => 'Ghế đôi',
            self::Aisle => 'Lối đi',
        };
    }

    /**
     * @return array<int, self>
     */
    public static function bookableCases(): array
    {
        return [
            self::Standard,
            self::Vip,
            self::Couple,
        ];
    }
}
