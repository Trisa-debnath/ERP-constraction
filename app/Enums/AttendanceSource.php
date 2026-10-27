<?php

namespace App\Enums;

enum AttendanceSource: string
{
    case Manual = 'manual';
    case Web = 'web';
    case MobileGps = 'mobile_gps';
    case Biometric = 'biometric';
    case Imported = 'imported';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Manual->value => 'Manual',
            self::Web->value => 'Web',
            self::MobileGps->value => 'Mobile GPS',
            self::Biometric->value => 'Biometric',
            self::Imported->value => 'Imported',
        ];
    }
}
