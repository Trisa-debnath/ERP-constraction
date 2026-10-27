<?php

namespace App\Enums;

enum EquipmentCondition: string
{
    case NewCondition = 'new_condition';
    case Good = 'good';
    case Fair = 'fair';
    case Poor = 'poor';
    case Damaged = 'damaged';
    case Unusable = 'unusable';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::NewCondition->value => 'New',
            self::Good->value => 'Good',
            self::Fair->value => 'Fair',
            self::Poor->value => 'Poor',
            self::Damaged->value => 'Damaged',
            self::Unusable->value => 'Unusable',
        ];
    }
}
