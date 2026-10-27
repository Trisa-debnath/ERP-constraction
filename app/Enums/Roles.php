<?php

namespace App\Enums;

enum Roles: string
{
    case Admin = 'admin';
    case Customer = 'customer';
    case Restaurant = 'restaurant';
    case Driver = 'driver';
    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}
