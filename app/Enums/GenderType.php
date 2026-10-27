<?php

namespace App\Enums;

enum GenderType: string
{
    case Male = 'male';
    case Female = 'female';
    case Other = 'other';
    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
    public static function getNameValues(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }
}
