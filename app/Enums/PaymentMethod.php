<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Vnpay = 'vnpay';
    case Momo = 'momo';
    case Zalopay = 'zalopay';
    case Cash = 'cash';

    public function label(): string
    {
        return match ($this) {
            self::Vnpay => 'VNPay',
            self::Momo => 'MoMo',
            self::Zalopay => 'ZaloPay',
            self::Cash => 'Tiền mặt tại quầy',
        };
    }
}
