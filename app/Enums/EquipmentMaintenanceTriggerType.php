<?php

namespace App\Enums;

enum EquipmentMaintenanceTriggerType: string
{
    case Date = 'date';
    case Mileage = 'mileage';
    case HourMeter = 'hour_meter';
    case DateAndMileage = 'date_and_mileage';
    case DateAndHourMeter = 'date_and_hour_meter';
    case MileageAndHourMeter = 'mileage_and_hour_meter';
    case Combined = 'combined';

    public function usesDate(): bool
    {
        return in_array($this, [
            self::Date,
            self::DateAndMileage,
            self::DateAndHourMeter,
            self::Combined,
        ], true);
    }

    public function usesMileage(): bool
    {
        return in_array($this, [
            self::Mileage,
            self::DateAndMileage,
            self::MileageAndHourMeter,
            self::Combined,
        ], true);
    }

    public function usesHourMeter(): bool
    {
        return in_array($this, [
            self::HourMeter,
            self::DateAndHourMeter,
            self::MileageAndHourMeter,
            self::Combined,
        ], true);
    }

    public static function options(): array
    {
        return [
            self::Date->value => 'Date',
            self::Mileage->value => 'Mileage',
            self::HourMeter->value => 'Hour Meter',
            self::DateAndMileage->value => 'Date + Mileage',
            self::DateAndHourMeter->value => 'Date + Hour Meter',
            self::MileageAndHourMeter->value => 'Mileage + Hour Meter',
            self::Combined->value => 'Date + Mileage + Hour Meter',
        ];
    }
}
