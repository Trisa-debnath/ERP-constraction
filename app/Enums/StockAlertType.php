<?php

namespace App\Enums;

enum StockAlertType: string
{
    case LowStock = 'low_stock';
    case OutOfStock = 'out_of_stock';
    case ExcessStock = 'excess_stock';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::LowStock->value => 'Low Stock',
            self::OutOfStock->value => 'Out of Stock',
            self::ExcessStock->value => 'Excess Stock',
        ];
    }
}
