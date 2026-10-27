<?php

namespace App\Enums;

enum EquipmentMaintenanceStatus: string
{
    case Scheduled = 'scheduled';
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Scheduled->value => 'Scheduled',
            self::Pending->value => 'Pending',
            self::InProgress->value => 'In Progress',
            self::Completed->value => 'Completed',
            self::Cancelled->value => 'Cancelled',
        ];
    }
}
