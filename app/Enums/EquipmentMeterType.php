<?php

namespace App\Enums;

enum EquipmentMeterType: string
{
    case None = 'none';
    case Mileage = 'mileage';
    case HourMeter = 'hour_meter';
    case Both = 'both';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::None->value => 'None',
            self::Mileage->value => 'Mileage',
            self::HourMeter->value => 'Hour Meter',
            self::Both->value => 'Both',
        ];
    }
}
