<?php

namespace App\Enums;

enum ApprovalRequestStepStatus: string
{
    case Pending = 'pending';
    case Current = 'current';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Returned = 'returned';
    case Cancelled = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
