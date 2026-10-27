<?php

namespace App\Enums;

enum SubcontractorContractStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Completed = 'completed';
    case Closed = 'closed';
    case Cancelled = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::Active->value => 'Active',
            self::Completed->value => 'Completed',
            self::Closed->value => 'Closed',
            self::Cancelled->value => 'Cancelled',
        ];
    }
}
