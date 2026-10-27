<?php

namespace App\Enums;

enum OccupantType: string
{
    case Staff = 'staff';
    case Contractor = 'contractor';
    case Consultant = 'consultant';
    case Visitor = 'visitor';
    case Vendor = 'vendor';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Staff->value => 'Staff',
            self::Contractor->value => 'Contractor',
            self::Consultant->value => 'Consultant',
            self::Visitor->value => 'Visitor',
            self::Vendor->value => 'Vendor',
        ];
    }
}
