<?php

namespace App\Enums;

enum PayrollStatus: string
{
    case Draft = 'draft';
    case Generated = 'generated';
    case Finalized = 'finalized';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::Generated->value => 'Generated',
            self::Finalized->value => 'Finalized',
        ];
    }
}
