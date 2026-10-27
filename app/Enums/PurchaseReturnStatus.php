<?php

namespace App\Enums;

enum PurchaseReturnStatus: string
{
    case Draft = 'draft';
    case PendingApproval = 'pending_approval';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::PendingApproval => 'Pending Approval',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public static function options(): array
    {
        return [
            self::Draft->value => 'Draft',
            self::PendingApproval->value => 'Pending Approval',
            self::Completed->value => 'Completed',
            self::Cancelled->value => 'Cancelled',
        ];
    }
}
