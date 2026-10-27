<?php

namespace App\Enums;

enum ApprovalActionDecision: string
{
    case Submitted = 'submitted';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Returned = 'returned';
    case Cancelled = 'cancelled';
    case Resubmitted = 'resubmitted';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Submitted->value => 'Submitted',
            self::Approved->value => 'Approved',
            self::Rejected->value => 'Rejected',
            self::Returned->value => 'Returned',
            self::Cancelled->value => 'Cancelled',
            self::Resubmitted->value => 'Resubmitted',
        ];
    }
}
