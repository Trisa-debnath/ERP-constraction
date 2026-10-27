<?php

namespace App\Modules\Notifications\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\ConstructionRole;
use App\Enums\MaterialIssueStatus;
use App\Enums\NotificationPriority;
use App\Enums\NotificationType;
use App\Enums\ProgressReportStatus;
use App\Models\ApprovalRequest;
use App\Models\EquipmentServiceReminder;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\ProgressReport;
use App\Models\StockAlert;

class ConstructionNotificationService
{
    public function __construct(
        private readonly NotificationPublisher $notificationPublisher,
        private readonly NotificationRecipientResolver $notificationRecipientResolver,
    ) {}

    public function notifyLowStockAlert(StockAlert $alert): void
    {
        $alert->loadMissing(['site.project', 'store', 'material.unit']);

        $recipients = $this->notificationRecipientResolver->siteUsersWithPermission($alert->site_id, 'admin.stock-alerts.index');

        // $superAdmins = $this->notificationRecipientResolver->usersByRole(ConstructionRole::SuperAdministrator->value);
        // $inventoryManagers = $this->notificationRecipientResolver->usersByRole(ConstructionRole::InventoryManager->value);

        // $recipients = $recipients
        //     ->merge($superAdmins)
        //     ->merge($inventoryManagers)
        //     ->unique('id')
        //     ->values();

        $this->notificationPublisher->publish(
            NotificationType::LowStockAlert,
            $recipients,
            __('Stock alert for :material', ['material' => $alert->material?->material_name ?? __('material')]),
            __(':site / :store has :type at :quantity against threshold :threshold.', [
                'site' => $alert->site?->site_name ?? __('Site'),
                'store' => $alert->store?->store_name ?? __('Store'),
                'type' => str($alert->alert_type?->value ?? $alert->alert_type)->replace('_', ' ')->title(),
                'quantity' => $alert->quantity_on_hand,
                'threshold' => $alert->threshold_quantity ?? '0.000',
            ]),
            [
                'url' => route('admin.stock-alerts.index', ['site_id' => $alert->site_id]),
                'stock_alert_id' => $alert->id,
            ],
            $alert->site_id,
            NotificationPriority::High,
            'stock-alert:'.$alert->id.':'.$alert->status?->value
        );
    }

    public function notifyApprovalPending(ApprovalRequest $approvalRequest): void
    {
        $approvalRequest->loadMissing(['site.project', 'currentStep.role', 'currentStep.user']);

        $recipients = $this->notificationRecipientResolver->approvalCurrentRecipients($approvalRequest);

        $this->notificationPublisher->publish(
            NotificationType::ApprovalPending,
            $recipients,
            __('Approval required: :title', ['title' => $approvalRequest->title]),
            __('Request :number is waiting for your review at :site.', [
                'number' => $approvalRequest->request_number,
                'site' => $approvalRequest->site?->site_name ?? __('company level'),
            ]),
            [
                'url' => route('admin.approvals.requests.show', $approvalRequest),
                'approval_request_id' => $approvalRequest->id,
                'status' => $approvalRequest->status?->value,
            ],
            $approvalRequest->site_id,
            NotificationPriority::High,
            'approval-pending:'.$approvalRequest->id.':'.($approvalRequest->current_step_order ?? 'none'),
            15
        );
    }

    public function notifyApprovalCompleted(ApprovalRequest $approvalRequest): void
    {
        $approvalRequest->loadMissing(['site.project', 'creator', 'submitter']);

        $recipients = collect([$approvalRequest->creator, $approvalRequest->submitter])
            ->filter()
            ->unique('id')
            ->values();

        $label = match ($approvalRequest->status) {
            ApprovalRequestStatus::Approved => __('approved'),
            ApprovalRequestStatus::Rejected => __('rejected'),
            ApprovalRequestStatus::Returned => __('returned'),
            ApprovalRequestStatus::Cancelled => __('cancelled'),
            default => strtolower((string) ($approvalRequest->status?->value ?? 'updated')),
        };

        $this->notificationPublisher->publish(
            NotificationType::ApprovalCompleted,
            $recipients,
            __('Approval update: :title', ['title' => $approvalRequest->title]),
            __('Request :number was :status.', [
                'number' => $approvalRequest->request_number,
                'status' => $label,
            ]),
            [
                'url' => route('admin.approvals.requests.show', $approvalRequest),
                'approval_request_id' => $approvalRequest->id,
                'status' => $approvalRequest->status?->value,
            ],
            $approvalRequest->site_id,
            $approvalRequest->status === ApprovalRequestStatus::Rejected ? NotificationPriority::High : NotificationPriority::Normal,
            'approval-complete:'.$approvalRequest->id.':'.($approvalRequest->status?->value ?? 'unknown'),
            10
        );
    }

    public function notifyMaterialIssuanceStage(MaterialIssueRequest $issueRequest): void
    {
        $issueRequest->loadMissing(['site.project', 'requester', 'issuer']);

        $recipients = match ($issueRequest->status) {
            MaterialIssueStatus::PendingSiteManagerApproval => $this->notificationRecipientResolver->usersByRole(
                ConstructionRole::SiteManager->value,
                siteId: $issueRequest->site_id,
            ),
            MaterialIssueStatus::PendingOfficeAdminConfirmation => $this->notificationRecipientResolver->usersByRole(
                ConstructionRole::SiteOfficeAdmin->value,
                siteId: $issueRequest->site_id,
            ),
            MaterialIssueStatus::Issued, MaterialIssueStatus::Closed, MaterialIssueStatus::Confirmed => collect([$issueRequest->requester]),
            default => collect([$issueRequest->requester]),
        };

        $this->notificationPublisher->publish(
            NotificationType::MaterialIssuanceStage,
            $recipients,
            __('Material issuance :number updated', ['number' => $issueRequest->issue_request_number]),
            __('The request is now :status for site :site.', [
                'status' => str($issueRequest->status?->value ?? $issueRequest->status)->replace('_', ' ')->title(),
                'site' => $issueRequest->site?->site_name ?? __('Site'),
            ]),
            [
                'url' => route('admin.material-issuances.show', $issueRequest),
                'material_issue_request_id' => $issueRequest->id,
                'status' => $issueRequest->status?->value,
            ],
            $issueRequest->site_id,
            in_array($issueRequest->status, [MaterialIssueStatus::PendingSiteManagerApproval, MaterialIssueStatus::PendingOfficeAdminConfirmation], true)
                ? NotificationPriority::High
                : NotificationPriority::Normal,
            'material-issuance:'.$issueRequest->id.':'.($issueRequest->status?->value ?? 'unknown'),
            10
        );
    }

    public function notifyMaterialTransferStage(MaterialTransfer $transfer, bool $discrepancyDetected = false): void
    {
        $transfer->loadMissing(['sourceSite.project', 'destinationSite.project', 'requester', 'receiver', 'dispatcher', 'completer']);

        $recipients = $this->notificationRecipientResolver->siteUsersWithPermission($transfer->source_site_id, 'admin.material-transfers.index')
            ->merge($this->notificationRecipientResolver->siteUsersWithPermission($transfer->destination_site_id, 'admin.material-transfers.index'))
            ->merge(collect([$transfer->requester]))
            ->unique('id')
            ->values();

        $type = $discrepancyDetected ? NotificationType::MaterialTransferDiscrepancy : NotificationType::MaterialTransferStage;
        $priority = $discrepancyDetected ? NotificationPriority::High : NotificationPriority::Normal;
        $title = $discrepancyDetected
            ? __('Transfer discrepancy: :number', ['number' => $transfer->transfer_number])
            : __('Material transfer :number updated', ['number' => $transfer->transfer_number]);
        $message = $discrepancyDetected
            ? __('Discrepancy recorded while receiving materials for transfer :number.', ['number' => $transfer->transfer_number])
            : __('Transfer status is now :status.', ['status' => str($transfer->status?->value ?? $transfer->status)->replace('_', ' ')->title()]);

        $this->notificationPublisher->publish(
            $type,
            $recipients,
            $title,
            $message,
            [
                'url' => route('admin.material-transfers.show', $transfer),
                'material_transfer_id' => $transfer->id,
                'status' => $transfer->status?->value,
                'discrepancy_detected' => $discrepancyDetected,
            ],
            $transfer->destination_site_id ?: $transfer->source_site_id,
            $priority,
            'material-transfer:'.$transfer->id.':'.($transfer->status?->value ?? 'unknown').':'.($discrepancyDetected ? 'discrepancy' : 'stage'),
            10
        );
    }

    public function notifyProgressReview(ProgressReport $report): void
    {
        $report->loadMissing(['site.project', 'submittedBy', 'reviewedBy', 'approvedBy', 'returnedBy']);

        $recipients = match ($report->status) {
            ProgressReportStatus::Submitted, ProgressReportStatus::UnderReview => $this->notificationRecipientResolver->siteUsersWithPermission(
                $report->site_id,
                'admin.progress-reports.review'
            ),
            ProgressReportStatus::Returned, ProgressReportStatus::Approved => collect([$report->submittedBy]),
            default => collect([$report->submittedBy]),
        };

        $this->notificationPublisher->publish(
            NotificationType::ProgressReview,
            $recipients,
            __('Progress report :number updated', ['number' => $report->report_number]),
            __('Progress report status is now :status for :site.', [
                'status' => str($report->status?->value ?? $report->status)->replace('_', ' ')->title(),
                'site' => $report->site?->site_name ?? __('Site'),
            ]),
            [
                'url' => route('admin.progress-reports.show', $report),
                'progress_report_id' => $report->id,
                'status' => $report->status?->value,
            ],
            $report->site_id,
            in_array($report->status, [ProgressReportStatus::Submitted, ProgressReportStatus::UnderReview], true)
                ? NotificationPriority::High
                : NotificationPriority::Normal,
            'progress-report:'.$report->id.':'.($report->status?->value ?? 'unknown'),
            10
        );
    }

    public function notifyMaintenanceReminder(EquipmentServiceReminder $reminder): void
    {
        $reminder->loadMissing(['equipment.assignedSite.project', 'plan']);

        $siteId = $reminder->equipment?->assigned_site_id;
        $state = data_get($reminder->metadata, 'state', 'upcoming');
        $recipients = $this->notificationRecipientResolver->siteUsersWithPermission($siteId, 'admin.equipment.maintenance.index');

        $this->notificationPublisher->publish(
            NotificationType::MaintenanceReminder,
            $recipients,
            __('Maintenance reminder: :equipment', ['equipment' => $reminder->equipment?->equipment_name ?? __('Equipment')]),
            __(':state service reminder for :plan.', [
                'state' => str((string) $state)->title(),
                'plan' => data_get($reminder->metadata, 'plan_name', __('maintenance plan')),
            ]),
            [
                'url' => route('admin.equipment.maintenance.index', ['equipment_id' => $reminder->equipment_id]),
                'equipment_service_reminder_id' => $reminder->id,
                'state' => $state,
            ],
            $siteId,
            $state === 'overdue' ? NotificationPriority::Critical : NotificationPriority::Normal,
            'maintenance-reminder:'.$reminder->reminder_key.':'.$state,
            720
        );
    }
}
