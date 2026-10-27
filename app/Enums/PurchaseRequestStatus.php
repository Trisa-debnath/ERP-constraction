<?php

namespace App\Enums;

enum PurchaseRequestStatus: string
{
    case Draft = 'draft';
    case PendingAuthorization = 'pending_authorization';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Purchased = 'purchased';
    case Closed = 'closed';

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::PendingAuthorization->value => 'Pending Authorization',
            self::Approved->value => 'Approved',
            self::Rejected->value => 'Rejected',
            self::Purchased->value => 'Purchased',
            self::Closed->value => 'Closed',
        ];
    }
}
