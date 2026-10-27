<?php

namespace App\Enums;

enum SubcontractorType: string
{
    case Individual = 'individual';
    case Company = 'company';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Individual->value => 'Individual',
            self::Company->value => 'Company',
        ];
    }
}
