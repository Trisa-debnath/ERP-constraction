<?php

namespace App\Enums;

enum EquipmentMovementType: string
{
    case InitialArrival = 'initial_arrival';
    case Dispatch = 'dispatch';
    case Transfer = 'transfer';
    case Return = 'return';
    case MaintenanceMove = 'maintenance_move';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::InitialArrival->value => 'Initial Arrival',
            self::Dispatch->value => 'Dispatch',
            self::Transfer->value => 'Transfer',
            self::Return->value => 'Return',
            self::MaintenanceMove->value => 'Maintenance Move',
        ];
    }
}
