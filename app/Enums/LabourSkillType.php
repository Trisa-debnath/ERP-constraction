<?php

namespace App\Enums;

enum LabourSkillType: string
{
    case Skilled = 'skilled';
    case Unskilled = 'unskilled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Skilled->value => 'Skilled',
            self::Unskilled->value => 'Unskilled',
        ];
    }
}
