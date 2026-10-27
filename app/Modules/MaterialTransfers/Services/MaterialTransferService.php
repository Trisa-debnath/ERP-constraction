<?php

namespace App\Modules\MaterialTransfers\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\ConstructionRole;
use App\Enums\InventoryTransactionType;
use App\Enums\MaterialTransferStatus;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\Material;
use App\Models\MaterialTransfer;
use App\Models\MaterialTransferEvent;
use App\Models\MaterialTransferItem;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalEligibilityService;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Common\Attachments\AttachmentService;
use App\Modules\Common\Documents\DocumentSequence;
use App\Modules\Inventory\Services\InventoryLedgerService;
use App\Modules\Notifications\Services\ConstructionNotificationService;
use Brick\Math\BigDecimal;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MaterialTransferService
{
    public function __construct(
        private readonly ApprovalEligibilityService $approvalEligibilityService,
        private readonly ApprovalRequestService $approvalRequestService,
        private readonly AttachmentService $attachmentService,
        private readonly InventoryLedgerService $inventoryLedgerService,
        private readonly MaterialTransferApprovalService $materialTransferApprovalService,
    ) {}

    public function canApproveTransfer(User $actor, MaterialTransfer $transfer, ?ApprovalRequest $approvalRequest = null): bool
    {
        if (! $this->isInventoryOrSiteManagerOrSuperAdmin($actor) || $transfer->status !== MaterialTransferStatus::Approved) {
            return false;
        }

        return ! $transfer->events()->where('event_type', 'approved')->exists();
    }

    public function canDispatchTransfer(User $actor, MaterialTransfer $transfer): bool
    {
        if (! $actor->hasRole(ConstructionRole::InventoryManager->value) && ! $actor->hasRole(ConstructionRole::SuperAdministrator->value)) {
            return false;
        }

        return in_array($transfer->status, [
            MaterialTransferStatus::Approved,
            MaterialTransferStatus::InTransit,
            MaterialTransferStatus::PartiallyReceived,
            MaterialTransferStatus::Received,
        ], true);
    }

    public function create(array $data, int $actorId): MaterialTransfer
    {
        return DB::transaction(function () use ($data, $actorId) {
            [$sourceStore, $destinationStore] = $this->resolveStores($data);

            $transfer = MaterialTransfer::create([
                'transfer_number' => $this->nextTransferNumber(),
                'source_site_id' => $sourceStore->site_id,
                'source_store_id' => $sourceStore->id,
                'destination_site_id' => $destinationStore->site_id,
                'destination_store_id' => $destinationStore->id,
                'requested_by' => $actorId,
                'transfer_date' => $data['transfer_date'] ?? null,
                'status' => MaterialTransferStatus::Draft->value,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $this->syncItems($transfer, collect($data['items']));
            $this->recordEvent($transfer, 'created', null, MaterialTransferStatus::Draft, $actorId, $data['remarks'] ?? null);

            return $this->freshTransfer($transfer);
        });
    }

    public function updateDraft(MaterialTransfer $transfer, array $data): MaterialTransfer
    {
        if (! in_array($transfer->status, [MaterialTransferStatus::Draft, MaterialTransferStatus::Rejected], true)) {
            throw ValidationException::withMessages([
                'status' => __('Only draft or rejected transfer requests can be edited.'),
            ]);
        }

        return DB::transaction(function () use ($transfer, $data) {
            [$sourceStore, $destinationStore] = $this->resolveStores($data);

            $transfer->update([
                'source_site_id' => $sourceStore->site_id,
                'source_store_id' => $sourceStore->id,
                'destination_site_id' => $destinationStore->site_id,
                'destination_store_id' => $destinationStore->id,
                'transfer_date' => $data['transfer_date'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'approved_by' => null,
                'approved_at' => null,
                'rejected_by' => null,
                'rejected_at' => null,
                'status' => MaterialTransferStatus::Draft->value,
            ]);

            $transfer->items()->delete();
            $this->syncItems($transfer->fresh(), collect($data['items']));
            $this->recordEvent($transfer->fresh(), 'updated', $transfer->status, MaterialTransferStatus::Draft, auth()->id() ?: $transfer->requested_by, $data['remarks'] ?? null);

            return $this->freshTransfer($transfer);
        });
    }

    public function submitForApproval(MaterialTransfer $transfer, User $actor): MaterialTransfer
    {
        if (! in_array($transfer->status, [MaterialTransferStatus::Draft, MaterialTransferStatus::Rejected], true)) {
            throw ValidationException::withMessages([
                'status' => __('Only draft or rejected transfer requests can be submitted.'),
            ]);
        }

        return DB::transaction(function () use ($transfer, $actor) {
            $transfer = MaterialTransfer::query()
                ->with(['items.material', 'approvalRequests.workflow'])
                ->lockForUpdate()
                ->findOrFail($transfer->id);

            $approvalRequest = $transfer->approvalRequests()->latest('id')->first();

            if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                throw ValidationException::withMessages([
                    'approval' => __('This transfer request is already pending approval.'),
                ]);
            }

            $workflow = $approvalRequest?->workflow ?? $this->workflowQuery()->first();

            if (! $workflow) {
                throw ValidationException::withMessages([
                    'workflow' => __('Configure an active approval workflow for material transfers before submitting.'),
                ]);
            }

            if (! $approvalRequest || in_array($approvalRequest->status, [ApprovalRequestStatus::Cancelled, ApprovalRequestStatus::Rejected], true)) {
                $approvalRequest = $this->approvalRequestService->create(
                    $this->approvalPayload($transfer, $workflow),
                    (int) $actor->id
                );
            } else {
                $approvalRequest = $this->approvalRequestService->updateDraft(
                    $approvalRequest,
                    $this->approvalPayload($transfer, $workflow)
                );
            }

            $approvalRequest = $this->approvalRequestService->submit($approvalRequest, $actor);
            $this->materialTransferApprovalService->syncFromApprovalRequest($approvalRequest, (int) $actor->id);
            $transfer = $this->freshTransfer($transfer);
            $this->recordEvent($transfer, 'submitted', MaterialTransferStatus::Draft, $transfer->status, (int) $actor->id, null);
            app(ConstructionNotificationService::class)->notifyMaterialTransferStage($transfer);

            return $transfer;
        });
    }

    public function approve(MaterialTransfer $transfer, array $data, User $actor): MaterialTransfer
    {
        return DB::transaction(function () use ($transfer, $data, $actor) {
            $transfer = $this->lockTransfer($transfer);

            if ($transfer->status !== MaterialTransferStatus::Approved) {
                throw ValidationException::withMessages([
                    'status' => __('Only approved transfer requests can record approved quantities.'),
                ]);
            }

            $this->ensureActorCanApprove($actor, $transfer);
            $this->syncApprovedQuantities($transfer, collect($data['items']));

            $beforeStatus = $transfer->status;
            $transfer = $this->freshTransfer($transfer);
            $this->recordEvent($transfer, 'approved', $beforeStatus, $transfer->status, (int) $actor->id, $data['remarks'] ?? null);
            app(ConstructionNotificationService::class)->notifyMaterialTransferStage($transfer);

            return $transfer;
        });
    }

    public function reject(MaterialTransfer $transfer, User $actor, string $remarks): MaterialTransfer
    {
        return DB::transaction(function () use ($transfer, $actor, $remarks) {
            $transfer = $this->lockTransfer($transfer);

            if ($transfer->status !== MaterialTransferStatus::Pending) {
                throw ValidationException::withMessages([
                    'status' => __('Only pending transfer requests can be rejected.'),
                ]);
            }

            $approvalRequest = $this->activeApprovalRequest($transfer);
            $beforeStatus = $transfer->status;
            $approvalRequest = $this->approvalRequestService->reject($approvalRequest, $actor, $remarks);
            $this->materialTransferApprovalService->syncFromApprovalRequest($approvalRequest, (int) $actor->id, $remarks);

            $transfer = $this->freshTransfer($transfer);
            $this->recordEvent($transfer, 'rejected', $beforeStatus, $transfer->status, (int) $actor->id, $remarks);
            app(ConstructionNotificationService::class)->notifyMaterialTransferStage($transfer);

            return $transfer;
        });
    }

    public function cancel(MaterialTransfer $transfer, User $actor, ?string $remarks = null): MaterialTransfer
    {
        return DB::transaction(function () use ($transfer, $actor, $remarks) {
            $transfer = $this->lockTransfer($transfer);

            if ($transfer->hasAnyDispatch()) {
                throw ValidationException::withMessages([
                    'status' => __('Dispatched transfer requests cannot be cancelled.'),
                ]);
            }

            $approvalRequest = $transfer->approvalRequests()->latest('id')->first();
            $beforeStatus = $transfer->status;

            if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                $this->approvalRequestService->cancel($approvalRequest, $actor, $remarks);
                $this->materialTransferApprovalService->syncFromApprovalRequest($approvalRequest->fresh(), (int) $actor->id, $remarks);
            } else {
                if (! in_array($transfer->status, [
                    MaterialTransferStatus::Draft,
                    MaterialTransferStatus::Rejected,
                    MaterialTransferStatus::Approved,
                ], true)) {
                    throw ValidationException::withMessages([
                        'status' => __('This transfer request cannot be cancelled in its current state.'),
                    ]);
                }

                $transfer->update([
                    'status' => MaterialTransferStatus::Cancelled->value,
                ]);
            }

            $transfer = $this->freshTransfer($transfer);
            $this->recordEvent($transfer, 'cancelled', $beforeStatus, $transfer->status, (int) $actor->id, $remarks);
            app(ConstructionNotificationService::class)->notifyMaterialTransferStage($transfer);

            return $transfer;
        });
    }

    public function dispatch(MaterialTransfer $transfer, array $data, User $actor): MaterialTransfer
    {
        return DB::transaction(function () use ($transfer, $data, $actor) {
            $transfer = $this->lockTransfer($transfer);
            $existingEvent = $this->duplicateEvent($transfer, $data['action_token'] ?? null);

            if ($existingEvent) {
                return $this->freshTransfer($transfer);
            }

            $this->ensureActorCanDispatch($actor);

            if (! in_array($transfer->status, [
                MaterialTransferStatus::Approved,
                MaterialTransferStatus::InTransit,
                MaterialTransferStatus::PartiallyReceived,
                MaterialTransferStatus::Received,
            ], true)) {
                throw ValidationException::withMessages([
                    'status' => __('Only approved or active transfers can dispatch materials.'),
                ]);
            }

            $payloads = collect($data['items'])
                ->filter(fn(array $item) => filled($item['material_transfer_item_id'] ?? null))
                ->keyBy(fn(array $item) => (int) $item['material_transfer_item_id']);

            $dispatchedAny = false;

            foreach ($transfer->items as $item) {
                $quantity = BigDecimal::of((string) ($payloads->get($item->id)['quantity_dispatched'] ?? '0'))->toScale(3);

                if ($quantity->isLessThan(BigDecimal::zero())) {
                    throw ValidationException::withMessages([
                        'items' => __('Dispatched quantity cannot be negative.'),
                    ]);
                }

                if ($quantity->isEqualTo(BigDecimal::zero())) {
                    continue;
                }

                if ($quantity->isGreaterThan(BigDecimal::of($item->remainingApprovedToDispatch()))) {
                    throw ValidationException::withMessages([
                        'items' => __('Dispatched quantity exceeds the remaining approved quantity for :material.', [
                            'material' => $item->material?->material_name ?? __('the selected material'),
                        ]),
                    ]);
                }

                $this->inventoryLedgerService->recordTransaction([
                    'site_id' => $transfer->source_site_id,
                    'store_id' => $transfer->source_store_id,
                    'material_id' => $item->material_id,
                    'transaction_type' => InventoryTransactionType::TransferDispatch,
                    'transaction_date' => now(),
                    'quantity_out' => (string) $quantity,
                    'reference_type' => MaterialTransfer::class,
                    'reference_id' => $transfer->id,
                    'reason' => __('Material transfer dispatch'),
                    'remarks' => $payloads->get($item->id)['remarks'] ?? $data['remarks'] ?? null,
                    'created_by' => $actor->id,
                    'approved_by' => $actor->id,
                    'approved_at' => now(),
                ]);

                $item->update([
                    'quantity_dispatched' => (string) BigDecimal::of((string) $item->quantity_dispatched)->plus($quantity)->toScale(3),
                ]);

                $dispatchedAny = true;
            }

            if (! $dispatchedAny) {
                throw ValidationException::withMessages([
                    'items' => __('At least one item must have a positive dispatched quantity.'),
                ]);
            }

            $beforeStatus = $transfer->status;
            $transfer->update([
                'status' => MaterialTransferStatus::InTransit->value,
                'dispatched_by' => $actor->id,
                'dispatched_at' => now(),
            ]);

            $transfer = $this->freshTransfer($transfer);
            $this->recordEvent(
                $transfer,
                'dispatch',
                $beforeStatus,
                $transfer->status,
                (int) $actor->id,
                $data['remarks'] ?? null,
                $data['action_token'] ?? null
            );
            app(ConstructionNotificationService::class)->notifyMaterialTransferStage($transfer);

            return $transfer;
        });
    }

    public function receive(MaterialTransfer $transfer, array $data, User $actor, array $evidenceFiles = []): MaterialTransfer
    {
        return DB::transaction(function () use ($transfer, $data, $actor, $evidenceFiles) {
            $transfer = $this->lockTransfer($transfer);
            $existingEvent = $this->duplicateEvent($transfer, $data['action_token'] ?? null);

            if ($existingEvent) {
                return $this->freshTransfer($transfer);
            }

            if (! in_array($transfer->status, [
                MaterialTransferStatus::InTransit,
                MaterialTransferStatus::PartiallyReceived,
                MaterialTransferStatus::Received,
            ], true)) {
                throw ValidationException::withMessages([
                    'status' => __('Only in-transit transfers can receive materials.'),
                ]);
            }

            $payloads = collect($data['items'])
                ->filter(fn(array $item) => filled($item['material_transfer_item_id'] ?? null))
                ->keyBy(fn(array $item) => (int) $item['material_transfer_item_id']);

            $receivedAny = false;
            $discrepancyDetected = false;

            foreach ($transfer->items as $item) {
                $received = BigDecimal::of((string) ($payloads->get($item->id)['quantity_received'] ?? '0'))->toScale(3);
                $damaged = BigDecimal::of((string) ($payloads->get($item->id)['quantity_damaged'] ?? '0'))->toScale(3);
                $missing = BigDecimal::of((string) ($payloads->get($item->id)['quantity_missing'] ?? '0'))->toScale(3);
                $accounted = $received->plus($damaged)->plus($missing);

                if ($accounted->isLessThan(BigDecimal::zero())) {
                    throw ValidationException::withMessages([
                        'items' => __('Receipt quantities cannot be negative.'),
                    ]);
                }

                if ($accounted->isEqualTo(BigDecimal::zero())) {
                    continue;
                }

                if ($accounted->isGreaterThan(BigDecimal::of($item->remainingDispatchedToAccount()))) {
                    throw ValidationException::withMessages([
                        'items' => __('Received, damaged, and missing quantities exceed the remaining dispatched quantity for :material.', [
                            'material' => $item->material?->material_name ?? __('the selected material'),
                        ]),
                    ]);
                }

                if ($received->isGreaterThan(BigDecimal::zero())) {
                    $this->inventoryLedgerService->recordTransaction([
                        'site_id' => $transfer->destination_site_id,
                        'store_id' => $transfer->destination_store_id,
                        'material_id' => $item->material_id,
                        'transaction_type' => InventoryTransactionType::TransferReceipt,
                        'transaction_date' => now(),
                        'quantity_in' => (string) $received,
                        'reference_type' => MaterialTransfer::class,
                        'reference_id' => $transfer->id,
                        'reason' => __('Material transfer receipt'),
                        'remarks' => $payloads->get($item->id)['remarks'] ?? $data['remarks'] ?? null,
                        'created_by' => $actor->id,
                        'approved_by' => $actor->id,
                        'approved_at' => now(),
                    ]);
                }

                $item->update([
                    'quantity_received' => (string) BigDecimal::of((string) $item->quantity_received)->plus($received)->toScale(3),
                    'quantity_damaged' => (string) BigDecimal::of((string) $item->quantity_damaged)->plus($damaged)->toScale(3),
                    'quantity_missing' => (string) BigDecimal::of((string) $item->quantity_missing)->plus($missing)->toScale(3),
                ]);

                $receivedAny = true;
                $discrepancyDetected = $discrepancyDetected || $damaged->isGreaterThan(BigDecimal::zero()) || $missing->isGreaterThan(BigDecimal::zero());
            }

            if (! $receivedAny) {
                throw ValidationException::withMessages([
                    'items' => __('At least one item must have a positive received, damaged, or missing quantity.'),
                ]);
            }

            foreach ($evidenceFiles as $file) {
                if (! $file instanceof UploadedFile) {
                    continue;
                }

                $this->attachmentService->storeFor($transfer, $file, (int) $actor->id, [
                    'media_folder_id' => filled($data['evidence_folder_id'] ?? null) ? (int) $data['evidence_folder_id'] : null,
                    'media_category_id' => filled($data['evidence_category_id'] ?? null) ? (int) $data['evidence_category_id'] : null,
                    'purpose' => $data['evidence_purpose'] ?? 'transfer_receipt_evidence',
                    'visibility' => 'site_users',
                    'metadata' => ['notes' => $data['remarks'] ?? null],
                    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
                    'site_id' => $transfer->destination_site_id,
                ]);
            }

            $transfer->refresh()->load('items');
            $hasOutstandingTransit = $transfer->items->contains(
                fn(MaterialTransferItem $item) => BigDecimal::of($item->remainingDispatchedToAccount())->isGreaterThan(BigDecimal::zero())
            );

            $beforeStatus = $transfer->status;
            $transfer->update([
                'status' => $hasOutstandingTransit
                    ? MaterialTransferStatus::PartiallyReceived->value
                    : MaterialTransferStatus::Received->value,
                'received_by' => $actor->id,
                'received_at' => now(),
            ]);

            $transfer = $this->freshTransfer($transfer);
            $this->recordEvent(
                $transfer,
                'receive',
                $beforeStatus,
                $transfer->status,
                (int) $actor->id,
                $data['remarks'] ?? null,
                $data['action_token'] ?? null
            );
            app(ConstructionNotificationService::class)->notifyMaterialTransferStage($transfer, $discrepancyDetected);

            return $transfer;
        });
    }

    public function close(MaterialTransfer $transfer, User $actor, ?string $remarks = null): MaterialTransfer
    {
        return DB::transaction(function () use ($transfer, $actor, $remarks) {
            $transfer = $this->lockTransfer($transfer);

            if ($transfer->status !== MaterialTransferStatus::Received) {
                throw ValidationException::withMessages([
                    'status' => __('Only fully received transfers can be completed.'),
                ]);
            }

            $beforeStatus = $transfer->status;
            $transfer->update([
                'status' => MaterialTransferStatus::Completed->value,
                'completed_by' => $actor->id,
                'completed_at' => now(),
            ]);

            $transfer = $this->freshTransfer($transfer);
            $this->recordEvent($transfer, 'completed', $beforeStatus, $transfer->status, (int) $actor->id, $remarks);
            app(ConstructionNotificationService::class)->notifyMaterialTransferStage($transfer);

            return $transfer;
        });
    }

    private function resolveStores(array $data): array
    {
        $sourceStore = SiteStore::query()
            ->where('id', $data['source_store_id'])
            ->where('site_id', $data['source_site_id'])
            ->firstOrFail();

        $destinationStore = SiteStore::query()
            ->where('id', $data['destination_store_id'])
            ->where('site_id', $data['destination_site_id'])
            ->firstOrFail();

        if ((int) $sourceStore->id === (int) $destinationStore->id) {
            throw ValidationException::withMessages([
                'destination_store_id' => __('Source and destination stores must be different.'),
            ]);
        }

        return [$sourceStore, $destinationStore];
    }

    private function syncItems(MaterialTransfer $transfer, Collection $items): void
    {
        $items = $items
            ->filter(fn(array $item) => filled($item['material_id'] ?? null) && filled($item['quantity_requested'] ?? null))
            ->values();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => __('At least one transfer item is required.'),
            ]);
        }

        if ($items->pluck('material_id')->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'items' => __('Each material may only appear once in a transfer request.'),
            ]);
        }

        $materials = Material::query()->whereIn('id', $items->pluck('material_id')->all())->get()->keyBy('id');

        $items->each(function (array $item) use ($transfer, $materials) {
            $material = $materials->get((int) $item['material_id']);

            if (! $material) {
                throw ValidationException::withMessages([
                    'items' => __('One or more materials are invalid.'),
                ]);
            }

            MaterialTransferItem::create([
                'material_transfer_id' => $transfer->id,
                'material_id' => $material->id,
                'quantity_requested' => $this->quantity($item['quantity_requested']),
                'quantity_approved' => '0.000',
                'quantity_dispatched' => '0.000',
                'quantity_received' => '0.000',
                'quantity_damaged' => '0.000',
                'quantity_missing' => '0.000',
                'remarks' => $item['remarks'] ?? null,
            ]);
        });
    }

    private function syncApprovedQuantities(MaterialTransfer $transfer, Collection $items): void
    {
        $payloads = $items
            ->filter(fn(array $item) => filled($item['material_transfer_item_id'] ?? null))
            ->keyBy(fn(array $item) => (int) $item['material_transfer_item_id']);

        $approvedAny = false;

        foreach ($transfer->items as $item) {
            $approved = BigDecimal::of((string) ($payloads->get($item->id)['quantity_approved'] ?? '0'))->toScale(3);

            if ($approved->isLessThan(BigDecimal::zero())) {
                throw ValidationException::withMessages([
                    'items' => __('Approved quantity cannot be negative.'),
                ]);
            }

            if ($approved->isGreaterThan(BigDecimal::of((string) $item->quantity_requested))) {
                throw ValidationException::withMessages([
                    'items' => __('Approved quantity cannot exceed the requested quantity for :material.', [
                        'material' => $item->material?->material_name ?? __('the selected material'),
                    ]),
                ]);
            }

            $item->update([
                'quantity_approved' => (string) $approved,
                'remarks' => $payloads->get($item->id)['remarks'] ?? $item->remarks,
            ]);

            $approvedAny = $approvedAny || $approved->isGreaterThan(BigDecimal::zero());
        }

        if (! $approvedAny) {
            throw ValidationException::withMessages([
                'items' => __('Approve at least one positive quantity before approving the transfer.'),
            ]);
        }
    }

    private function approvalPayload(MaterialTransfer $transfer, ApprovalWorkflow $workflow): array
    {
        $transfer->loadMissing(['items.material', 'sourceSite', 'sourceStore', 'destinationSite', 'destinationStore', 'requester']);

        return [
            'workflow_id' => $workflow->id,
            'approvable_type' => MaterialTransfer::class,
            'approvable_id' => $transfer->id,
            'site_id' => $transfer->source_site_id,
            'title' => __('Material Transfer Approval :number', ['number' => $transfer->transfer_number]),
            'summary' => $transfer->remarks ?: __('Approval requested for material transfer :number.', ['number' => $transfer->transfer_number]),
            'payload' => [
                'transfer_number' => $transfer->transfer_number,
                'transfer_date' => $transfer->transfer_date?->toDateString(),
                'source_site' => $transfer->sourceSite?->site_name,
                'source_store' => $transfer->sourceStore?->store_name,
                'destination_site' => $transfer->destinationSite?->site_name,
                'destination_store' => $transfer->destinationStore?->store_name,
                'items' => $transfer->items->map(fn(MaterialTransferItem $item) => [
                    'material' => $item->material?->material_name,
                    'requested_quantity' => $item->quantity_requested,
                ])->all(),
            ],
        ];
    }

    private function nextTransferNumber(): string
    {
        $type = 'material_transfer';
        $scope = '';
        $prefix = 'MTR';
        $padding = (int) config('construction.documents.padding', 5);
        $periodFormat = (string) config('construction.documents.period_format', 'Ym');
        $period = now()->format($periodFormat);

        $sequence = DocumentSequence::query()
            ->where('type', $type)
            ->where('scope', $scope)
            ->where('period', $period)
            ->lockForUpdate()
            ->first();

        $existingMaxNumber = (int) MaterialTransfer::withTrashed()
            ->where('transfer_number', 'like', $prefix.'-'.$period.'-%')
            ->selectRaw("COALESCE(MAX(CAST(SUBSTRING_INDEX(transfer_number, '-', -1) AS UNSIGNED)), 0) as max_number")
            ->value('max_number');

        if ($sequence === null) {
            $sequence = new DocumentSequence([
                'type' => $type,
                'scope' => $scope,
                'period' => $period,
                'prefix' => $prefix,
                'number' => 0,
            ]);
        }

        $sequence->prefix = Str::upper($prefix);
        $sequence->number = max((int) $sequence->number, $existingMaxNumber) + 1;
        $sequence->save();

        return sprintf(
            '%s-%s-%s',
            $sequence->prefix,
            $sequence->period,
            str_pad((string) $sequence->number, $padding, '0', STR_PAD_LEFT),
        );
    }

    private function workflowQuery()
    {
        return ApprovalWorkflow::query()
            ->where('applies_to_type', MaterialTransfer::class)
            ->where('is_active', true)
            ->orderByDesc('id');
    }

    private function activeApprovalRequest(MaterialTransfer $transfer): ApprovalRequest
    {
        $approvalRequest = $transfer->approvalRequests()->latest('id')->first();

        if (! $approvalRequest || ! in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
            throw ValidationException::withMessages([
                'approval' => __('No active approval request exists for this transfer.'),
            ]);
        }

        return $approvalRequest;
    }

    private function ensureActorCanApprove(User $actor, MaterialTransfer $transfer): void
    {
        if (! $this->canApproveTransfer($actor, $transfer)) {
            throw ValidationException::withMessages([
                'approval' => __('This transfer has already been approved, or you are not allowed to approve it.'),
            ]);
        }
    }

    private function ensureActorCanDispatch(User $actor): void
    {
        if (! $actor->hasRole(ConstructionRole::InventoryManager->value)) {
            throw ValidationException::withMessages([
                'approval' => __('Only inventory managers can dispatch approved transfers.'),
            ]);
        }
    }

    private function isInventoryOrSiteManagerOrSuperAdmin(User $actor): bool
    {
        return $actor->isSuperAdministrator() || $actor->hasRole(ConstructionRole::InventoryManager->value)|| $actor->hasRole(ConstructionRole::SiteManager->value) ;
    }

    private function lockTransfer(MaterialTransfer $transfer): MaterialTransfer
    {
        return MaterialTransfer::query()
            ->with(['items.material', 'attachments', 'approvalRequests.currentStep'])
            ->lockForUpdate()
            ->findOrFail($transfer->id);
    }

    private function duplicateEvent(MaterialTransfer $transfer, ?string $token): ?MaterialTransferEvent
    {
        if (blank($token)) {
            return null;
        }

        return $transfer->events()->where('action_token', $token)->lockForUpdate()->first();
    }

    private function recordEvent(
        MaterialTransfer $transfer,
        string $eventType,
        ?MaterialTransferStatus $fromStatus,
        MaterialTransferStatus $toStatus,
        int $actorId,
        ?string $remarks = null,
        ?string $actionToken = null
    ): void {
        MaterialTransferEvent::create([
            'material_transfer_id' => $transfer->id,
            'event_type' => $eventType,
            'action_token' => $actionToken,
            'from_status' => $fromStatus?->value,
            'to_status' => $toStatus->value,
            'action_by' => $actorId,
            'action_at' => now(),
            'remarks' => $remarks,
        ]);
    }

    private function freshTransfer(MaterialTransfer $transfer): MaterialTransfer
    {
        return MaterialTransfer::query()->with([
            'sourceSite.project',
            'sourceStore',
            'destinationSite.project',
            'destinationStore',
            'requester',
            'approver',
            'rejector',
            'dispatcher',
            'receiver',
            'completer',
            'items.material.unit',
            'events.actor',
            'attachments.uploader',
            'approvalRequests.currentStep',
        ])->findOrFail($transfer->id);
    }

    private function quantity(string|int|float $value): string
    {
        return (string) BigDecimal::of((string) $value)->toScale(3);
    }
}
