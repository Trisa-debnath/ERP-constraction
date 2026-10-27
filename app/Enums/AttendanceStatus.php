<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Absent = 'absent';
    case Late = 'late';
    case HalfDay = 'half_day';
    case Leave = 'leave';
    case Holiday = 'holiday';
    case Weekend = 'weekend';
    case OnDuty = 'on_duty';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Present->value => 'Present',
            self::Absent->value => 'Absent',
            self::Late->value => 'Late',
            self::HalfDay->value => 'Half Day',
            self::Leave->value => 'Leave',
            self::Holiday->value => 'Holiday',
            self::Weekend->value => 'Weekend',
            self::OnDuty->value => 'On Duty',
        ];
    }
}
