<?php

namespace App\Enums;

enum RoomType: string
{
    case TwoD = '2D';
    case ThreeD = '3D';
    case Imax = 'IMAX';
    case FourDX = '4DX';

    public function label(): string
    {
        return $this->value;
    }
}
