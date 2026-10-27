<?php

namespace App\Enums;

enum ApprovalRequestStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case InProgress = 'in_progress';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Returned = 'returned';
    case Cancelled = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::Submitted->value => 'Submitted',
            self::InProgress->value => 'In Progress',
            self::Approved->value => 'Approved',
            self::Rejected->value => 'Rejected',
            self::Returned->value => 'Returned',
            self::Cancelled->value => 'Cancelled',
        ];
    }

    public function isTerminal(): bool
    {
        return in_array($this, [
            self::Approved,
            self::Rejected,
            self::Cancelled,
        ], true);
    }
}
