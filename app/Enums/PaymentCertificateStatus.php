<?php

namespace App\Enums;

enum PaymentCertificateStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Paid = 'paid';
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
            self::Approved->value => 'Approved',
            self::Rejected->value => 'Rejected',
            self::Paid->value => 'Paid',
            self::Cancelled->value => 'Cancelled',
        ];
    }
}
