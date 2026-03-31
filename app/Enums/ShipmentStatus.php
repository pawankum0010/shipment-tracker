<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case Pending = 'Pending';
    case InTransit = 'In Transit';
    case Delivered = 'Delivered';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
