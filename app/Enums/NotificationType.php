<?php

namespace App\Enums;

enum NotificationType: string
{
    case LowStockAlert = 'low_stock_alert';
    case ApprovalPending = 'approval_pending';
    case ApprovalCompleted = 'approval_completed';
    case MaterialIssuanceStage = 'material_issuance_stage';
    case MaterialTransferStage = 'material_transfer_stage';
    case MaterialTransferDiscrepancy = 'material_transfer_discrepancy';
    case ProgressReview = 'progress_review';
    case MaintenanceReminder = 'maintenance_reminder';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::LowStockAlert->value => 'Low Stock Alerts',
            self::ApprovalPending->value => 'Pending Approvals',
            self::ApprovalCompleted->value => 'Approval Outcomes',
            self::MaterialIssuanceStage->value => 'Material Issuance Stages',
            self::MaterialTransferStage->value => 'Material Transfer Stages',
            self::MaterialTransferDiscrepancy->value => 'Transfer Discrepancies',
            self::ProgressReview->value => 'Progress Review',
            self::MaintenanceReminder->value => 'Maintenance Reminders',
        ];
    }
}
