<?php

namespace App\Enums;

enum EquipmentStatus: string
{
    case Available = 'available';
    case AssignedToSite = 'assigned_to_site';
    case InUse = 'in_use';
    case InTransit = 'in_transit';
    case UnderMaintenance = 'under_maintenance';
    case OutOfService = 'out_of_service';
    case Returned = 'returned';
    case Dispatched = 'dispatched';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Available->value => 'Available',
            self::AssignedToSite->value => 'Assigned to Site',
            self::InUse->value => 'In Use',
            self::InTransit->value => 'In Transit',
            self::UnderMaintenance->value => 'Under Maintenance',
            self::OutOfService->value => 'Out of Service',
            self::Returned->value => 'Returned',
            self::Dispatched->value => 'Dispatched',
        ];
    }

    /**
     * Statuses selectable for manual entry (asset create, status-history create).
     * Other statuses (in_transit, under_maintenance, returned, dispatched, out_of_service)
     * are system-driven via dispatch/arrival/maintenance flows only.
     */
    public static function manualOptions(): array
    {
        return [
            self::Available->value => 'Available',
            self::AssignedToSite->value => 'Assigned to Site',
            self::InUse->value => 'In Use',
        ];
    }
}
