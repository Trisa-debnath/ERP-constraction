<?php

namespace App\Enums;

enum NotificationPriority: string
{
    case Low = 'low';
    case Normal = 'normal';
    case High = 'high';
    case Critical = 'critical';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Low->value => 'Low',
            self::Normal->value => 'Normal',
            self::High->value => 'High',
            self::Critical->value => 'Critical',
        ];
    }
}
