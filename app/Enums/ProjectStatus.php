<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Planning = 'planning';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Planning->value => 'Planning',
            self::Active->value => 'Active',
            self::OnHold->value => 'On Hold',
            self::Completed->value => 'Completed',
            self::Cancelled->value => 'Cancelled',
        ];
    }
}
