<?php

namespace App\Enums;

enum OccupancyStatus: string
{
    case Active = 'active';
    case Ended = 'ended';
    case Cancelled = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Active->value => 'Active',
            self::Ended->value => 'Ended',
            self::Cancelled->value => 'Cancelled',
        ];
    }
}
