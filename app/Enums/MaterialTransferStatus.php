<?php

namespace App\Enums;

enum MaterialTransferStatus: string
{
    case Draft = 'draft';
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case InTransit = 'in_transit';
    case PartiallyReceived = 'partially_received';
    case Received = 'received';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::Pending->value => 'Pending Approval',
            self::Approved->value => 'Approved',
            self::Rejected->value => 'Rejected',
            self::InTransit->value => 'In Transit',
            self::PartiallyReceived->value => 'Partially Received',
            self::Received->value => 'Received',
            self::Completed->value => 'Completed',
            self::Cancelled->value => 'Cancelled',
        ];
    }
}
