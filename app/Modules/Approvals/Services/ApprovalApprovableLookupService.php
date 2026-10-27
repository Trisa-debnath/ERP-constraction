<?php

namespace App\Modules\Approvals\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\EquipmentMaintenanceStatus;
use App\Enums\EquipmentMovementStatus;
use App\Enums\MaterialIssueStatus;
use App\Enums\MaterialTransferStatus;
use App\Enums\ProgressReportStatus;
use App\Enums\PurchaseRequestStatus;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\ProgressReport;
use App\Models\PurchaseReorderRequest;
use App\Models\User;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class ApprovalApprovableLookupService
{
    public const MODEL_TYPES = [
        PurchaseReorderRequest::class,
        MaterialTransfer::class,
        MaterialIssueRequest::class,
        ProgressReport::class,
        EquipmentMovement::class,
        EquipmentMaintenanceRecord::class,
    ];

    public function isModelBacked(string $appliesToType): bool
    {
        return in_array($appliesToType, self::MODEL_TYPES, true);
    }

    public function optionsFor(ApprovalWorkflow $workflow, User $user, ?int $siteId = null): array
    {
        return $this->baseQuery($workflow->applies_to_type, $user, $siteId)
            ?->get()
            ->mapWithKeys(fn (Model $record) => [$record->getKey() => $this->label($workflow->applies_to_type, $record)])
            ->all() ?? [];
    }

    public function labelFor(ApprovalRequest $approvalRequest): ?string
    {
        if (! $approvalRequest->approvable_type || ! $approvalRequest->approvable_id) {
            return null;
        }

        $record = $approvalRequest->approvable_type::query()->find($approvalRequest->approvable_id);

        return $record ? $this->label($approvalRequest->approvable_type, $record) : null;
    }

    public function eligibleRecord(ApprovalWorkflow $workflow, int $approvableId, User $user, ?int $siteId = null): Model
    {
        $record = $this->baseQuery($workflow->applies_to_type, $user, $siteId)
            ?->whereKey($approvableId)
            ->first();

        if (! $record) {
            throw ValidationException::withMessages([
                'approvable_id' => __('The selected record is not available for approval under this workflow.'),
            ]);
        }

        return $record;
    }

    private function baseQuery(string $appliesToType, User $user, ?int $siteId = null): ?Builder
    {
        $siteIds = SiteRepository::accessibleQuery($user)->pluck('sites.id')->all();

        if ($siteId !== null) {
            $siteIds = array_intersect($siteIds, [$siteId]);
        }

        $siteIds = $siteIds ?: [0];

        $withoutActiveApproval = fn (Builder $query) => $query->whereDoesntHave('approvalRequests', function (Builder $approvalQuery) {
            $approvalQuery->whereIn('status', [ApprovalRequestStatus::Submitted->value, ApprovalRequestStatus::InProgress->value]);
        });

        return match ($appliesToType) {
            PurchaseReorderRequest::class => $withoutActiveApproval(
                PurchaseReorderRequest::query()
                    ->whereIn('site_id', $siteIds)
                    ->where('status', PurchaseRequestStatus::Draft->value)
            )->orderByDesc('id'),

            MaterialTransfer::class => $withoutActiveApproval(
                MaterialTransfer::query()
                    ->where(function (Builder $query) use ($siteIds) {
                        $query->whereIn('source_site_id', $siteIds)->orWhereIn('destination_site_id', $siteIds);
                    })
                    ->whereIn('status', [MaterialTransferStatus::Draft->value, MaterialTransferStatus::Rejected->value])
            )->orderByDesc('id'),

            MaterialIssueRequest::class => $withoutActiveApproval(
                MaterialIssueRequest::query()
                    ->whereIn('site_id', $siteIds)
                    ->whereIn('status', [MaterialIssueStatus::Draft->value, MaterialIssueStatus::SiteManagerRejected->value])
            )->orderByDesc('id'),

            ProgressReport::class => $withoutActiveApproval(
                ProgressReport::query()
                    ->whereIn('site_id', $siteIds)
                    ->whereIn('status', [ProgressReportStatus::Draft->value, ProgressReportStatus::Returned->value])
            )->orderByDesc('id'),

            EquipmentMovement::class => $withoutActiveApproval(
                EquipmentMovement::query()
                    ->with('equipment')
                    ->whereIn('site_id', $siteIds)
                    ->whereIn('status', [EquipmentMovementStatus::Draft->value, EquipmentMovementStatus::Returned->value])
            )->orderByDesc('id'),

            EquipmentMaintenanceRecord::class => $withoutActiveApproval(
                EquipmentMaintenanceRecord::query()
                    ->with('equipment')
                    ->whereIn('site_id', $siteIds)
                    ->whereIn('status', [EquipmentMaintenanceStatus::Scheduled->value, EquipmentMaintenanceStatus::Pending->value])
            )->orderByDesc('id'),

            default => null,
        };
    }

    private function label(string $appliesToType, Model $record): string
    {
        return match ($appliesToType) {
            PurchaseReorderRequest::class => $record->reorder_number,
            MaterialTransfer::class => $record->transfer_number,
            MaterialIssueRequest::class => $record->issue_request_number,
            ProgressReport::class => $record->report_number,
            EquipmentMovement::class => trim($record->movement_number.' — '.($record->equipment?->equipment_name ?? '')),
            EquipmentMaintenanceRecord::class => trim($record->maintenance_number.' — '.($record->equipment?->equipment_name ?? '')),
            default => (string) $record->getKey(),
        };
    }
}
