<?php

namespace App\Enums;

enum StockAlertStatus: string
{
    case Open = 'open';
    case Acknowledged = 'acknowledged';
    case Resolved = 'resolved';
    case Ignored = 'ignored';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Open->value => 'Open',
            self::Acknowledged->value => 'Acknowledged',
            self::Resolved->value => 'Resolved',
            self::Ignored->value => 'Ignored',
        ];
    }
}
