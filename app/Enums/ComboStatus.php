<?php

namespace App\Enums;

enum ComboStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Đang bán',
            self::Inactive => 'Ngừng bán',
        };
    }
}
