<?php

namespace App\Enums;

enum EquipmentMovementStatus: string
{
    case Draft = 'draft';
    case PendingApproval = 'pending_approval';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Dispatched = 'dispatched';
    case InTransit = 'in_transit';
    case Received = 'received';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Returned = 'returned';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::PendingApproval->value => 'Pending Approval',
            self::Approved->value => 'Approved',
            self::Rejected->value => 'Rejected',
            self::Dispatched->value => 'Dispatched',
            self::InTransit->value => 'In Transit',
            self::Received->value => 'Received',
            self::Completed->value => 'Completed',
            self::Cancelled->value => 'Cancelled',
            self::Returned->value => 'Returned',
        ];
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Completed, self::Rejected, self::Cancelled], true);
    }
}
