<?php

namespace App\Modules\Purchasing\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\PurchaseRequestStatus;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\Material;
use App\Models\PurchaseReorderItem;
use App\Models\PurchaseReorderRequest;
use App\Models\SiteMaterialStock;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Common\Documents\DocumentNumberService;
use Brick\Math\BigDecimal;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseReorderService
{
    public function __construct(
        private readonly ApprovalRequestService $approvalRequestService,
        private readonly DocumentNumberService $documentNumberService,
    ) {}

    public function create(array $data, int $actorId): PurchaseReorderRequest
    {
        return DB::transaction(function () use ($data, $actorId) {
            $store = SiteStore::query()
                ->where('id', $data['store_id'])
                ->where('site_id', $data['site_id'])
                ->firstOrFail();

            $request = PurchaseReorderRequest::create([
                'reorder_number' => $this->documentNumberService->next('purchase_reorder', scope: (string) $data['site_id'], prefix: 'PRR'),
                'site_id' => $store->site_id,
                'store_id' => $store->id,
                'supplier_id' => $data['supplier_id'] ?? null,
                'required_date' => $data['required_date'] ?? null,
                'requested_by' => $actorId,
                'status' => PurchaseRequestStatus::Draft->value,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $this->syncItems($request, collect($data['items']));

            return $request->fresh(['site.project', 'store', 'supplier', 'requester', 'items.material.unit', 'items.supplier']);
        });
    }

    public function updateDraft(PurchaseReorderRequest $purchaseRequest, array $data): PurchaseReorderRequest
    {
        if ($purchaseRequest->status !== PurchaseRequestStatus::Draft) {
            throw ValidationException::withMessages([
                'status' => __('Only draft reorder requests can be edited.'),
            ]);
        }

        return DB::transaction(function () use ($purchaseRequest, $data) {
            $store = SiteStore::query()
                ->where('id', $data['store_id'])
                ->where('site_id', $data['site_id'])
                ->firstOrFail();

            $purchaseRequest->update([
                'site_id' => $store->site_id,
                'store_id' => $store->id,
                'supplier_id' => $data['supplier_id'] ?? null,
                'required_date' => $data['required_date'] ?? null,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $purchaseRequest->items()->delete();
            $this->syncItems($purchaseRequest->fresh(), collect($data['items']));

            return $purchaseRequest->fresh(['site.project', 'store', 'supplier', 'requester', 'items.material.unit', 'items.supplier']);
        });
    }

    public function submitForAuthorization(PurchaseReorderRequest $purchaseRequest, User $actor): PurchaseReorderRequest
    {
        if ($purchaseRequest->status !== PurchaseRequestStatus::Draft) {
            throw ValidationException::withMessages([
                'status' => __('Only draft reorder requests can be submitted.'),
            ]);
        }

        return DB::transaction(function () use ($purchaseRequest, $actor) {
            $purchaseRequest = PurchaseReorderRequest::query()
                ->with(['items.material', 'approvalRequests.workflow'])
                ->lockForUpdate()
                ->findOrFail($purchaseRequest->id);

            $approvalRequest = $purchaseRequest->approvalRequests()->latest('id')->first();
            // dd($approvalRequest);

            if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                throw ValidationException::withMessages([
                    'approval' => __('This reorder request is already pending authorization.'),
                ]);
            }

            $workflow = $approvalRequest?->workflow ?? $this->workflowQuery()->first();

            if (! $workflow) {
                throw ValidationException::withMessages([
                    'workflow' => __('Configure an active approval workflow for purchase reorder requests before submitting.'),
                ]);
            }

            if (! $approvalRequest || in_array($approvalRequest->status, [ApprovalRequestStatus::Cancelled, ApprovalRequestStatus::Rejected], true)) {
                $approvalRequest = $this->approvalRequestService->create(
                    $this->approvalPayload($purchaseRequest, $workflow),
                    (int) $actor->id
                );
            } else {
                $approvalRequest = $this->approvalRequestService->updateDraft(
                    $approvalRequest,
                    $this->approvalPayload($purchaseRequest, $workflow)
                );
            }

            $approvalRequest = $this->approvalRequestService->submit($approvalRequest, $actor);

            $purchaseRequest->update([
                'status' => PurchaseRequestStatus::PendingAuthorization->value,
                'submitted_at' => now(),
            ]);

            return $purchaseRequest->fresh(['site.project', 'store', 'supplier', 'requester', 'authorizer', 'items.material.unit', 'items.supplier', 'approvalRequests.currentStep']);
        });
    }

    public function syncFromApprovalRequest(ApprovalRequest $approvalRequest, int $actorId): void
    {
        if ($approvalRequest->approvable_type !== PurchaseReorderRequest::class || ! $approvalRequest->approvable_id) {
            return;
        }

        $purchaseRequest = PurchaseReorderRequest::query()->find($approvalRequest->approvable_id);

        if (! $purchaseRequest) {
            return;
        }

        if (in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
            $purchaseRequest->update([
                'status' => PurchaseRequestStatus::PendingAuthorization->value,
                'submitted_at' => $purchaseRequest->submitted_at ?? now(),
            ]);

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Approved) {
            $purchaseRequest->update([
                'status' => PurchaseRequestStatus::Approved->value,
                'authorized_by' => $actorId,
                'authorized_at' => now(),
            ]);

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Returned) {
            $purchaseRequest->update([
                'status' => PurchaseRequestStatus::Draft->value,
                'authorized_by' => null,
                'authorized_at' => null,
            ]);

            return;
        }

        if (in_array($approvalRequest->status, [ApprovalRequestStatus::Rejected, ApprovalRequestStatus::Cancelled], true)) {
            $purchaseRequest->update([
                'status' => PurchaseRequestStatus::Rejected->value,
                'authorized_by' => $approvalRequest->status === ApprovalRequestStatus::Rejected ? $actorId : null,
                'authorized_at' => $approvalRequest->status === ApprovalRequestStatus::Rejected ? now() : null,
            ]);
        }
    }

    private function syncItems(PurchaseReorderRequest $purchaseRequest, Collection $items): void
    {
        $items = $items
            ->filter(fn (array $item) => filled($item['material_id'] ?? null) && filled($item['requested_quantity'] ?? null))
            ->values();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => __('At least one reorder item is required.'),
            ]);
        }

        if ($items->pluck('material_id')->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'items' => __('Each material may only appear once in a reorder request.'),
            ]);
        }

        $materials = Material::query()->whereIn('id', $items->pluck('material_id')->all())->get()->keyBy('id');
        $stocks = SiteMaterialStock::query()
            ->where('site_id', $purchaseRequest->site_id)
            ->where('store_id', $purchaseRequest->store_id)
            ->whereIn('material_id', $items->pluck('material_id')->all())
            ->get()
            ->keyBy('material_id');

        $items->each(function (array $item) use ($purchaseRequest, $materials, $stocks) {
            $material = $materials->get((int) $item['material_id']);

            if (! $material) {
                throw ValidationException::withMessages([
                    'items' => __('One or more materials are invalid.'),
                ]);
            }

            $stock = $stocks->get($material->id);
            $currentStock = $stock?->quantity_on_hand ?? '0.000';
            $reorderLevel = $stock?->reorder_level ?? $material->default_reorder_level ?? '0.000';

            PurchaseReorderItem::create([
                'purchase_reorder_request_id' => $purchaseRequest->id,
                'material_id' => $material->id,
                'current_stock' => $this->quantity($currentStock),
                'reorder_level' => $this->quantity($reorderLevel),
                'requested_quantity' => $this->quantity($item['requested_quantity']),
                'estimated_unit_cost' => filled($item['estimated_unit_cost'] ?? null)
                    ? $this->money($item['estimated_unit_cost'])
                    : ($material->purchase_cost ?? null),
                'supplier_id' => $item['supplier_id'] ?? null,
                'remarks' => $item['remarks'] ?? null,
            ]);
        });
    }

    private function approvalPayload(PurchaseReorderRequest $purchaseRequest, ApprovalWorkflow $workflow): array
    {
        $purchaseRequest->loadMissing(['items.material', 'site', 'store', 'supplier', 'requester']);

        return [
            'workflow_id' => $workflow->id,
            'approvable_type' => PurchaseReorderRequest::class,
            'approvable_id' => $purchaseRequest->id,
            'site_id' => $purchaseRequest->site_id,
            'title' => __('Purchase Reorder Authorization :number', ['number' => $purchaseRequest->reorder_number]),
            'summary' => $purchaseRequest->remarks ?: __('Authorization requested for purchase reorder :number.', ['number' => $purchaseRequest->reorder_number]),
            'payload' => [
                'reorder_number' => $purchaseRequest->reorder_number,
                'required_date' => $purchaseRequest->required_date?->toDateString(),
                'site' => $purchaseRequest->site?->site_name,
                'store' => $purchaseRequest->store?->store_name,
                'supplier' => $purchaseRequest->supplier?->supplier_name,
                'items' => $purchaseRequest->items->map(fn (PurchaseReorderItem $item) => [
                    'material' => $item->material?->material_name,
                    'current_stock' => $item->current_stock,
                    'reorder_level' => $item->reorder_level,
                    'requested_quantity' => $item->requested_quantity,
                ])->all(),
            ],
        ];
    }

    private function workflowQuery()
    {
        return ApprovalWorkflow::query()
            ->where('applies_to_type', PurchaseReorderRequest::class)
            ->where('is_active', true)
            ->orderBy('id');
    }

    private function quantity(string|int|float $value): string
    {
        return (string) BigDecimal::of((string) $value)->toScale(3);
    }

    private function money(string|int|float $value): string
    {
        return (string) BigDecimal::of((string) $value)->toScale(4);
    }
}
