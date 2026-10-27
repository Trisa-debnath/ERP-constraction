<?php

namespace App\Modules\MaterialIssuance\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\InventoryTransactionType;
use App\Enums\MaterialIssueStatus;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\Material;
use App\Models\MaterialIssueItem;
use App\Models\MaterialIssueReceipt;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialIssueReturn;
use App\Models\MaterialIssueReturnItem;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Common\Attachments\AttachmentService;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Modules\Inventory\Services\InventoryLedgerService;
use App\Modules\Notifications\Services\ConstructionNotificationService;
use Brick\Math\BigDecimal;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaterialIssuanceService
{
    public function __construct(
        private readonly ApprovalRequestService $approvalRequestService,
        private readonly AttachmentService $attachmentService,
        private readonly DocumentNumberService $documentNumberService,
        private readonly InventoryLedgerService $inventoryLedgerService,
        private readonly MaterialIssuanceApprovalService $materialIssuanceApprovalService,
    ) {}

    public function create(array $data, int $actorId): MaterialIssueRequest
    {
        return DB::transaction(function () use ($data, $actorId) {
            $store = $this->resolveStore($data);

            $issueRequest = MaterialIssueRequest::create([
                'issue_request_number' => $this->documentNumberService->next('material_issue', scope: (string) $store->site_id, prefix: 'MIS'),
                'site_id' => $store->site_id,
                'store_id' => $store->id,
                'requested_by' => $actorId,
                'requested_for_employee_id' => $data['requested_for_employee_id'] ?? null,
                'receiver_name' => $data['receiver_name'] ?? null,
                'purpose_of_use' => $data['purpose_of_use'],
                'issue_date' => $data['issue_date'] ?? null,
                'status' => MaterialIssueStatus::Draft->value,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $this->syncItems($issueRequest, collect($data['items']), 'quantity_requested');

            return $issueRequest->fresh(['site.project', 'store', 'requester', 'requestedForEmployee', 'items.material.unit']);
        });
    }

    public function updateDraft(MaterialIssueRequest $issueRequest, array $data): MaterialIssueRequest
    {
        if (! in_array($issueRequest->status, [MaterialIssueStatus::Draft, MaterialIssueStatus::SiteManagerRejected], true)) {
            throw ValidationException::withMessages([
                'status' => __('Only draft or site-manager-rejected issue requests can be edited.'),
            ]);
        }

        return DB::transaction(function () use ($issueRequest, $data) {
            $store = $this->resolveStore($data);

            $issueRequest->update([
                'site_id' => $store->site_id,
                'store_id' => $store->id,
                'requested_for_employee_id' => $data['requested_for_employee_id'] ?? null,
                'receiver_name' => $data['receiver_name'] ?? null,
                'purpose_of_use' => $data['purpose_of_use'],
                'issue_date' => $data['issue_date'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'site_manager_approval_status' => 'pending',
                'site_manager_approved_by' => null,
                'site_manager_approved_at' => null,
                'site_manager_remarks' => null,
                'office_admin_confirmation_status' => 'pending',
                'office_admin_confirmed_by' => null,
                'office_admin_confirmed_at' => null,
                'office_admin_remarks' => null,
                'submitted_at' => null,
                'status' => MaterialIssueStatus::Draft->value,
            ]);

            $issueRequest->items()->delete();
            $this->syncItems($issueRequest->fresh(), collect($data['items']), 'quantity_requested');

            return $issueRequest->fresh(['site.project', 'store', 'requester', 'requestedForEmployee', 'items.material.unit']);
        });
    }

    public function submitForApproval(MaterialIssueRequest $issueRequest, User $actor): MaterialIssueRequest
    {
        if (! in_array($issueRequest->status, [MaterialIssueStatus::Draft, MaterialIssueStatus::SiteManagerRejected], true)) {
            throw ValidationException::withMessages([
                'status' => __('Only draft or site-manager-rejected issue requests can be submitted.'),
            ]);
        }

        return DB::transaction(function () use ($issueRequest, $actor) {
            $issueRequest = MaterialIssueRequest::query()
                ->with(['items.material', 'approvalRequests.workflow'])
                ->lockForUpdate()
                ->findOrFail($issueRequest->id);

            $approvalRequest = $issueRequest->approvalRequests()->latest('id')->first();

            if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                throw ValidationException::withMessages([
                    'approval' => __('This material issue request is already pending approval.'),
                ]);
            }

            $workflow = $approvalRequest?->workflow ?? $this->workflowQuery()->first();

            if (! $workflow) {
                throw ValidationException::withMessages([
                    'workflow' => __('Configure an active approval workflow for material issuance requests before submitting.'),
                ]);
            }

            if (! $approvalRequest || in_array($approvalRequest->status, [ApprovalRequestStatus::Cancelled, ApprovalRequestStatus::Rejected], true)) {
                $approvalRequest = $this->approvalRequestService->create(
                    $this->approvalPayload($issueRequest, $workflow),
                    (int) $actor->id
                );
            } else {
                $approvalRequest = $this->approvalRequestService->updateDraft(
                    $approvalRequest,
                    $this->approvalPayload($issueRequest, $workflow)
                );
            }

            $approvalRequest = $this->approvalRequestService->submit($approvalRequest, $actor);
            $this->materialIssuanceApprovalService->syncFromApprovalRequest($approvalRequest, (int) $actor->id);

            return $issueRequest->fresh(['site.project', 'store', 'requester', 'requestedForEmployee', 'items.material.unit', 'approvalRequests.currentStep']);
        });
    }

    public function approveBySiteManager(MaterialIssueRequest $issueRequest, array $data, User $actor): MaterialIssueRequest
    {
        return DB::transaction(function () use ($issueRequest, $data, $actor) {
            $issueRequest = $this->lockRequest($issueRequest);

            if ($issueRequest->status !== MaterialIssueStatus::PendingSiteManagerApproval) {
                throw ValidationException::withMessages([
                    'status' => __('Only requests pending site manager approval can be approved.'),
                ]);
            }

            $this->syncStageQuantities($issueRequest, collect($data['items']), 'quantity_approved', 'quantity_requested', __('approved'));
            $approvalRequest = $this->activeApprovalRequest($issueRequest);
            $approvalRequest = $this->approvalRequestService->approve($approvalRequest, $actor, $data['remarks'] ?? null);
            $this->materialIssuanceApprovalService->syncFromApprovalRequest($approvalRequest, (int) $actor->id, $data['remarks'] ?? null);

            return $issueRequest->fresh(['site.project', 'store', 'requester', 'requestedForEmployee', 'items.material.unit', 'approvalRequests.currentStep']);
        });
    }

    public function rejectBySiteManager(MaterialIssueRequest $issueRequest, User $actor, string $remarks): MaterialIssueRequest
    {
        return DB::transaction(function () use ($issueRequest, $actor, $remarks) {
            $issueRequest = $this->lockRequest($issueRequest);

            if ($issueRequest->status !== MaterialIssueStatus::PendingSiteManagerApproval) {
                throw ValidationException::withMessages([
                    'status' => __('Only requests pending site manager approval can be rejected.'),
                ]);
            }

            $approvalRequest = $this->activeApprovalRequest($issueRequest);
            $approvalRequest = $this->approvalRequestService->reject($approvalRequest, $actor, $remarks);
            $this->materialIssuanceApprovalService->syncFromApprovalRequest($approvalRequest, (int) $actor->id, $remarks);

            return $issueRequest->fresh(['site.project', 'store', 'requester', 'requestedForEmployee', 'items.material.unit', 'approvalRequests.currentStep']);
        });
    }

    public function confirmByOfficeAdmin(MaterialIssueRequest $issueRequest, array $data, User $actor): MaterialIssueRequest
    {
        return DB::transaction(function () use ($issueRequest, $data, $actor) {
            $issueRequest = $this->lockRequest($issueRequest);

            if ($issueRequest->status !== MaterialIssueStatus::PendingOfficeAdminConfirmation) {
                throw ValidationException::withMessages([
                    'status' => __('Only site-manager-approved requests can be confirmed.'),
                ]);
            }

            $this->syncStageQuantities($issueRequest, collect($data['items']), 'quantity_confirmed', 'quantity_approved', __('confirmed'));
            $approvalRequest = $this->activeApprovalRequest($issueRequest);
            $approvalRequest = $this->approvalRequestService->approve($approvalRequest, $actor, $data['remarks'] ?? null);
            $this->materialIssuanceApprovalService->syncFromApprovalRequest($approvalRequest, (int) $actor->id, $data['remarks'] ?? null);

            return $issueRequest->fresh(['site.project', 'store', 'requester', 'requestedForEmployee', 'items.material.unit', 'approvalRequests.currentStep']);
        });
    }

    public function issue(MaterialIssueRequest $issueRequest, array $data, User $actor, ?UploadedFile $signatureFile = null): MaterialIssueRequest
    {
        return DB::transaction(function () use ($issueRequest, $data, $actor, $signatureFile) {
            $issueRequest = $this->lockRequest($issueRequest);

            if (! in_array($issueRequest->status, [MaterialIssueStatus::Confirmed, MaterialIssueStatus::Issued], true)) {
                throw ValidationException::withMessages([
                    'status' => __('Only confirmed or partially issued requests can post physical issue quantities.'),
                ]);
            }

            $itemPayloads = collect($data['items'])
                ->filter(fn (array $item) => filled($item['material_issue_item_id'] ?? null))
                ->keyBy(fn (array $item) => (int) $item['material_issue_item_id']);

            $issuedAny = false;

            foreach ($issueRequest->items as $item) {
                $quantity = BigDecimal::of((string) ($itemPayloads->get($item->id)['quantity_issued'] ?? '0'))->toScale(3);

                if ($quantity->isLessThan(BigDecimal::zero())) {
                    throw ValidationException::withMessages([
                        'items' => __('Issued quantity cannot be negative.'),
                    ]);
                }

                if ($quantity->isEqualTo(BigDecimal::zero())) {
                    continue;
                }

                if ($quantity->isGreaterThan(BigDecimal::of($item->remainingConfirmedToIssue()))) {
                    throw ValidationException::withMessages([
                        'items' => __('Issued quantity exceeds the remaining confirmed quantity for :material.', [
                            'material' => $item->material?->material_name ?? __('the selected material'),
                        ]),
                    ]);
                }

                $issuedAny = true;
            }

            if (! $issuedAny) {
                throw ValidationException::withMessages([
                    'items' => __('At least one item must have a positive issued quantity.'),
                ]);
            }

            $receipt = $issueRequest->receipt()->lockForUpdate()->first();

            if (! $receipt && ! $signatureFile) {
                throw ValidationException::withMessages([
                    'receiver_signature' => __('A receiver signature is required when posting the first physical issue.'),
                ]);
            }

            $receiverName = $data['receiver_name'] ?? $issueRequest->receiver_name;

            if (blank($receiverName)) {
                throw ValidationException::withMessages([
                    'receiver_name' => __('Receiver name is required when posting a physical issue.'),
                ]);
            }

            if (! $receipt) {
                $receipt = MaterialIssueReceipt::create([
                    'material_issue_request_id' => $issueRequest->id,
                    'receipt_number' => $this->documentNumberService->next('material_issue_receipt', scope: (string) $issueRequest->site_id, prefix: 'MIR'),
                    'issue_date' => $data['issue_date'] ?? $issueRequest->issue_date ?? now()->toDateString(),
                    'receiver_name' => $receiverName,
                    'receiver_employee_id' => $data['receiver_employee_id'] ?? $issueRequest->requested_for_employee_id,
                    'issued_by' => $actor->id,
                    'confirmed_by' => $issueRequest->office_admin_confirmed_by,
                    'remarks' => $data['remarks'] ?? $issueRequest->remarks,
                ]);
            } else {
                $receipt->update([
                    'issue_date' => $data['issue_date'] ?? $receipt->issue_date?->toDateString(),
                    'receiver_name' => $receiverName,
                    'receiver_employee_id' => $data['receiver_employee_id'] ?? $receipt->receiver_employee_id,
                    'remarks' => $data['remarks'] ?? $receipt->remarks,
                ]);
            }

            if ($signatureFile) {
                $attachment = $this->attachmentService->storeFor($receipt, $signatureFile, (int) $actor->id, [
                    'purpose' => 'receiver_signature',
                    'visibility' => 'site_users',
                    'site_id' => $issueRequest->site_id,
                    'media_folder_id' => filled($data['signature_folder_id'] ?? null) ? (int) $data['signature_folder_id'] : null,
                    'media_category_id' => filled($data['signature_category_id'] ?? null) ? (int) $data['signature_category_id'] : null,
                    'allowed_extensions' => ['jpg', 'jpeg', 'png'],
                    'max_size_kb' => 4096,
                ]);

                $receipt->update([
                    'receiver_signature_attachment_id' => $attachment->id,
                ]);
            }

            foreach ($issueRequest->items as $item) {
                $quantity = BigDecimal::of((string) ($itemPayloads->get($item->id)['quantity_issued'] ?? '0'))->toScale(3);

                if ($quantity->isEqualTo(BigDecimal::zero())) {
                    continue;
                }

                $this->inventoryLedgerService->recordTransaction([
                    'site_id' => $issueRequest->site_id,
                    'store_id' => $issueRequest->store_id,
                    'material_id' => $item->material_id,
                    'transaction_type' => InventoryTransactionType::MaterialIssue,
                    'transaction_date' => now()->setDateFrom($receipt->issue_date),
                    'quantity_out' => (string) $quantity,
                    'employee_id' => $receipt->receiver_employee_id,
                    'reference_type' => MaterialIssueReceipt::class,
                    'reference_id' => $receipt->id,
                    'reason' => __('Material issue'),
                    'remarks' => $itemPayloads->get($item->id)['remarks'] ?? $data['remarks'] ?? $item->remarks,
                    'created_by' => $actor->id,
                    'approved_by' => $issueRequest->office_admin_confirmed_by ?? $actor->id,
                    'approved_at' => $issueRequest->office_admin_confirmed_at ?? now(),
                ]);

                $item->update([
                    'quantity_issued' => (string) BigDecimal::of((string) $item->quantity_issued)->plus($quantity)->toScale(3),
                ]);
            }

            $issueRequest->update([
                'receiver_name' => $receiverName,
                'issue_date' => $receipt->issue_date,
                'status' => MaterialIssueStatus::Issued->value,
                'issued_by' => $actor->id,
                'issued_at' => now(),
            ]);

            $issueRequest = $issueRequest->fresh([
                'site.project',
                'store',
                'requester',
                'requestedForEmployee',
                'items.material.unit',
                'receipt.signatureAttachment',
                'returns.items.material',
                'approvalRequests.currentStep',
            ]);

            app(ConstructionNotificationService::class)->notifyMaterialIssuanceStage($issueRequest);

            return $issueRequest;
        });
    }

    public function returnUnused(MaterialIssueRequest $issueRequest, array $data, User $actor): MaterialIssueRequest
    {
        return DB::transaction(function () use ($issueRequest, $data, $actor) {
            $issueRequest = $this->lockRequest($issueRequest);

            if ($issueRequest->status !== MaterialIssueStatus::Issued) {
                throw ValidationException::withMessages([
                    'status' => __('Only issued requests can post unused-material returns.'),
                ]);
            }

            $itemPayloads = collect($data['items'])
                ->filter(fn (array $item) => filled($item['material_issue_item_id'] ?? null))
                ->keyBy(fn (array $item) => (int) $item['material_issue_item_id']);

            $returnedAny = false;

            foreach ($issueRequest->items as $item) {
                $quantity = BigDecimal::of((string) ($itemPayloads->get($item->id)['quantity_returned'] ?? '0'))->toScale(3);

                if ($quantity->isLessThan(BigDecimal::zero())) {
                    throw ValidationException::withMessages([
                        'items' => __('Returned quantity cannot be negative.'),
                    ]);
                }

                if ($quantity->isEqualTo(BigDecimal::zero())) {
                    continue;
                }

                if ($quantity->isGreaterThan(BigDecimal::of($item->availableToReturn()))) {
                    throw ValidationException::withMessages([
                        'items' => __('Return quantity exceeds the available issued quantity for :material.', [
                            'material' => $item->material?->material_name ?? __('the selected material'),
                        ]),
                    ]);
                }

                $returnedAny = true;
            }

            if (! $returnedAny) {
                throw ValidationException::withMessages([
                    'items' => __('At least one item must have a positive return quantity.'),
                ]);
            }

            $returnRecord = MaterialIssueReturn::create([
                'material_issue_request_id' => $issueRequest->id,
                'return_number' => $this->documentNumberService->next('material_issue_return', scope: (string) $issueRequest->site_id, prefix: 'MRT'),
                'return_date' => $data['return_date'],
                'returned_by' => $actor->id,
                'received_by' => $actor->id,
                'remarks' => $data['remarks'] ?? null,
            ]);

            foreach ($issueRequest->items as $item) {
                $payload = $itemPayloads->get($item->id);
                $quantity = BigDecimal::of((string) ($payload['quantity_returned'] ?? '0'))->toScale(3);

                if ($quantity->isEqualTo(BigDecimal::zero())) {
                    continue;
                }

                MaterialIssueReturnItem::create([
                    'material_issue_return_id' => $returnRecord->id,
                    'material_issue_item_id' => $item->id,
                    'material_id' => $item->material_id,
                    'quantity_returned' => (string) $quantity,
                    'remarks' => $payload['remarks'] ?? null,
                ]);

                $this->inventoryLedgerService->recordTransaction([
                    'site_id' => $issueRequest->site_id,
                    'store_id' => $issueRequest->store_id,
                    'material_id' => $item->material_id,
                    'transaction_type' => InventoryTransactionType::MaterialReturn,
                    'transaction_date' => now()->setDateFrom($returnRecord->return_date),
                    'quantity_in' => (string) $quantity,
                    'employee_id' => $issueRequest->requested_for_employee_id,
                    'reference_type' => MaterialIssueReturn::class,
                    'reference_id' => $returnRecord->id,
                    'reason' => __('Unused material return'),
                    'remarks' => $payload['remarks'] ?? $data['remarks'] ?? $item->remarks,
                    'created_by' => $actor->id,
                    'approved_by' => $actor->id,
                    'approved_at' => now(),
                ]);

                $item->update([
                    'quantity_returned_total' => (string) BigDecimal::of((string) $item->quantity_returned_total)->plus($quantity)->toScale(3),
                ]);
            }

            return $issueRequest->fresh([
                'site.project',
                'store',
                'requester',
                'requestedForEmployee',
                'items.material.unit',
                'receipt.signatureAttachment',
                'returns.items.material',
                'approvalRequests.currentStep',
            ]);
        });
    }

    public function close(MaterialIssueRequest $issueRequest, User $actor): MaterialIssueRequest
    {
        return DB::transaction(function () use ($issueRequest) {
            $issueRequest = $this->lockRequest($issueRequest);

            if ($issueRequest->status !== MaterialIssueStatus::Issued) {
                throw ValidationException::withMessages([
                    'status' => __('Only issued requests can be closed.'),
                ]);
            }

            $issueRequest->update([
                'status' => MaterialIssueStatus::Closed->value,
                'closed_at' => now(),
            ]);

            $issueRequest = $issueRequest->fresh([
                'site.project',
                'store',
                'requester',
                'requestedForEmployee',
                'items.material.unit',
                'receipt.signatureAttachment',
                'returns.items.material',
                'approvalRequests.currentStep',
            ]);

            app(ConstructionNotificationService::class)->notifyMaterialIssuanceStage($issueRequest);

            return $issueRequest;
        });
    }

    private function resolveStore(array $data): SiteStore
    {
        return SiteStore::query()
            ->where('id', $data['store_id'])
            ->where('site_id', $data['site_id'])
            ->firstOrFail();
    }

    private function syncItems(MaterialIssueRequest $issueRequest, Collection $items, string $quantityField): void
    {
        $items = $items
            ->filter(fn (array $item) => filled($item['material_id'] ?? null) && filled($item[$quantityField] ?? null))
            ->values();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => __('At least one material item is required.'),
            ]);
        }

        if ($items->pluck('material_id')->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'items' => __('Each material may only appear once in a material issue request.'),
            ]);
        }

        $materials = Material::query()->whereIn('id', $items->pluck('material_id')->all())->get()->keyBy('id');

        $items->each(function (array $item) use ($issueRequest, $materials, $quantityField) {
            $material = $materials->get((int) $item['material_id']);

            if (! $material) {
                throw ValidationException::withMessages([
                    'items' => __('One or more materials are invalid.'),
                ]);
            }

            MaterialIssueItem::create([
                'material_issue_request_id' => $issueRequest->id,
                'material_id' => $material->id,
                'quantity_requested' => $this->quantity($item[$quantityField]),
                'remarks' => $item['remarks'] ?? null,
            ]);
        });
    }

    private function syncStageQuantities(
        MaterialIssueRequest $issueRequest,
        Collection $items,
        string $targetColumn,
        string $sourceColumn,
        string $stageLabel,
    ): void {
        $items = $items->keyBy(fn (array $item) => (int) ($item['material_issue_item_id'] ?? 0));
        $hasPositive = false;

        foreach ($issueRequest->items as $item) {
            $payload = $items->get($item->id);

            if (! $payload) {
                throw ValidationException::withMessages([
                    'items' => __('Each line item must be included when quantities are :stage.', ['stage' => $stageLabel]),
                ]);
            }

            $quantity = BigDecimal::of((string) ($payload[$targetColumn] ?? '0'))->toScale(3);
            $ceiling = BigDecimal::of((string) $item->{$sourceColumn})->toScale(3);

            if ($quantity->isLessThan(BigDecimal::zero())) {
                throw ValidationException::withMessages([
                    'items' => __('Quantities cannot be negative.'),
                ]);
            }

            if ($quantity->isGreaterThan($ceiling)) {
                throw ValidationException::withMessages([
                    'items' => __('The :stage quantity cannot exceed the prior stage quantity for :material.', [
                        'stage' => $stageLabel,
                        'material' => $item->material?->material_name ?? __('the selected material'),
                    ]),
                ]);
            }

            if ($quantity->isGreaterThan(BigDecimal::zero())) {
                $hasPositive = true;
            }

            $item->update([
                $targetColumn => (string) $quantity,
                'remarks' => $payload['remarks'] ?? $item->remarks,
            ]);
        }

        if (! $hasPositive) {
            throw ValidationException::withMessages([
                'items' => __('At least one item must have a positive quantity before this stage can continue.'),
            ]);
        }
    }

    private function activeApprovalRequest(MaterialIssueRequest $issueRequest): ApprovalRequest
    {
        $approvalRequest = $issueRequest->approvalRequests()->latest('id')->first();

        if (! $approvalRequest || ! in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
            throw ValidationException::withMessages([
                'approval' => __('The linked approval workflow is not currently actionable.'),
            ]);
        }

        return $approvalRequest;
    }

    private function lockRequest(MaterialIssueRequest $issueRequest): MaterialIssueRequest
    {
        $issueRequest = MaterialIssueRequest::query()
            ->with([
                'items.material',
                'approvalRequests.currentStep',
                'receipt.signatureAttachment',
                'returns.items.material',
                'site.project',
                'store',
                'requester',
                'requestedForEmployee',
            ])
            ->lockForUpdate()
            ->findOrFail($issueRequest->id);

        $issueRequest->setRelation(
            'items',
            $issueRequest->items()->with('material.unit')->lockForUpdate()->get()
        );

        return $issueRequest;
    }

    private function workflowQuery()
    {
        return ApprovalWorkflow::query()
            ->where('applies_to_type', MaterialIssueRequest::class)
            ->where('is_active', true)
            ->orderBy('id');
    }

    private function approvalPayload(MaterialIssueRequest $issueRequest, ApprovalWorkflow $workflow): array
    {
        $issueRequest->loadMissing(['items.material', 'site', 'store', 'requester', 'requestedForEmployee']);

        return [
            'workflow_id' => $workflow->id,
            'approvable_type' => MaterialIssueRequest::class,
            'approvable_id' => $issueRequest->id,
            'site_id' => $issueRequest->site_id,
            'title' => __('Material Issue Approval :number', ['number' => $issueRequest->issue_request_number]),
            'summary' => $issueRequest->remarks ?: __('Approval requested for material issue :number.', ['number' => $issueRequest->issue_request_number]),
            'payload' => [
                'issue_request_number' => $issueRequest->issue_request_number,
                'receiver_name' => $issueRequest->receiver_name,
                'requested_for' => $issueRequest->requestedForEmployee?->name,
                'issue_date' => $issueRequest->issue_date?->toDateString(),
                'purpose_of_use' => $issueRequest->purpose_of_use,
                'site' => $issueRequest->site?->site_name,
                'store' => $issueRequest->store?->store_name,
                'items' => $issueRequest->items->map(fn (MaterialIssueItem $item) => [
                    'material' => $item->material?->material_name,
                    'requested_quantity' => $item->quantity_requested,
                    'approved_quantity' => $item->quantity_approved,
                    'confirmed_quantity' => $item->quantity_confirmed,
                ])->all(),
            ],
        ];
    }

    private function quantity(string|int|float $value): string
    {
        return (string) BigDecimal::of((string) $value)->toScale(3);
    }
}
