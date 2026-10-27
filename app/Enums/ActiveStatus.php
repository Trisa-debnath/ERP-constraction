<?php

namespace App\Enums;

enum ActiveStatus: int
{
    case Active   = 1;
    case Inactive = 0;

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function getNameValues(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }
}
