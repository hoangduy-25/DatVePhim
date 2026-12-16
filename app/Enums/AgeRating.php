<?php

namespace App\Enums;

enum AgeRating: string
{
    case P = 'P';
    case K = 'K';
    case T13 = 'T13';
    case T16 = 'T16';
    case T18 = 'T18';

    public function label(): string
    {
        return match ($this) {
            self::P => 'P - Phổ biến mọi lứa tuổi',
            self::K => 'K - Dưới 13 tuổi có người giám hộ',
            self::T13 => 'T13 - Từ 13 tuổi trở lên',
            self::T16 => 'T16 - Từ 16 tuổi trở lên',
            self::T18 => 'T18 - Từ 18 tuổi trở lên',
        };
    }
}
