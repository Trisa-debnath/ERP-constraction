<?php

namespace App\Enums;

enum EquipmentOwnershipType: string
{
    case Owned = 'owned';
    case Rented = 'rented';
    case Leased = 'leased';
    case Borrowed = 'borrowed';
    case ContractorProvided = 'contractor_provided';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Owned->value => 'Owned',
            self::Rented->value => 'Rented',
            self::Leased->value => 'Leased',
            self::Borrowed->value => 'Borrowed',
            self::ContractorProvided->value => 'Contractor Provided',
        ];
    }
}
