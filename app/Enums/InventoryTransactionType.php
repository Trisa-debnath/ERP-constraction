<?php

namespace App\Enums;

enum InventoryTransactionType: string
{
    case OpeningBalance = 'opening_balance';
    case PurchaseReceipt = 'purchase_receipt';
    case MaterialIssue = 'material_issue';
    case MaterialReturn = 'material_return';
    case TransferDispatch = 'transfer_dispatch';
    case TransferReceipt = 'transfer_receipt';
    case Damaged = 'damaged';
    case Lost = 'lost';
    case PositiveAdjustment = 'positive_adjustment';
    case NegativeAdjustment = 'negative_adjustment';
    case Correction = 'correction';
    case PurchaseReturn = 'purchase_return';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::OpeningBalance->value => 'Opening Balance',
            self::PurchaseReceipt->value => 'Purchase Receipt',
            self::MaterialIssue->value => 'Material Issue',
            self::MaterialReturn->value => 'Material Return',
            self::TransferDispatch->value => 'Transfer Dispatch',
            self::TransferReceipt->value => 'Transfer Receipt',
            self::Damaged->value => 'Damaged',
            self::Lost->value => 'Lost',
            self::PositiveAdjustment->value => 'Positive Adjustment',
            self::NegativeAdjustment->value => 'Negative Adjustment',
            self::Correction->value => 'Correction',
            self::PurchaseReturn->value => 'Purchase Return',
        ];
    }

    public function isInbound(): bool
    {
        return in_array($this, [
            self::OpeningBalance,
            self::PurchaseReceipt,
            self::MaterialReturn,
            self::TransferReceipt,
            self::PositiveAdjustment,
            self::Correction,
        ], true);
    }

    public function isOutbound(): bool
    {
        return in_array($this, [
            self::MaterialIssue,
            self::TransferDispatch,
            self::Damaged,
            self::Lost,
            self::NegativeAdjustment,
            self::PurchaseReturn,
        ], true);
    }
}
