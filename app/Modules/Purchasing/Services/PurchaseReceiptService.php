<?php

namespace App\Modules\Purchasing\Services;

use App\Enums\InventoryTransactionType;
use App\Enums\PurchaseRequestStatus;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReceiptItem;
use App\Models\PurchaseReorderItem;
use App\Models\PurchaseReorderRequest;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Modules\Inventory\Services\InventoryLedgerService;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseReceiptService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
        private readonly InventoryLedgerService $inventoryLedgerService,
    ) {}

    public function receive(array $data, int $actorId): PurchaseReceipt
    {
        return DB::transaction(function () use ($data, $actorId) {
            if (filled($data['idempotency_key'] ?? null)) {
                $existingReceipt = PurchaseReceipt::query()
                    ->where('idempotency_key', $data['idempotency_key'])
                    ->lockForUpdate()
                    ->first();

                if ($existingReceipt) {
                    return $existingReceipt->fresh(['site.project', 'store', 'supplier', 'purchaseRequest.items.material.unit', 'receiver', 'approver', 'items.material', 'attachments']);
                }
            }

            $purchaseRequest = PurchaseReorderRequest::query()
                ->with(['items.material', 'site', 'store'])
                ->lockForUpdate()
                ->findOrFail($data['purchase_reorder_request_id']);

            if (! in_array($purchaseRequest->status, [PurchaseRequestStatus::Approved, PurchaseRequestStatus::Purchased], true)) {
                throw ValidationException::withMessages([
                    'purchase_reorder_request_id' => __('Only approved or partially purchased reorder requests can receive goods.'),
                ]);
            }

            if ((int) $purchaseRequest->site_id !== (int) $data['site_id'] || (int) $purchaseRequest->store_id !== (int) $data['store_id']) {
                throw ValidationException::withMessages([
                    'site_id' => __('The selected site and store must match the approved reorder request.'),
                ]);
            }

            $items = collect($data['items'])
                ->filter(fn (array $item) => filled($item['purchase_reorder_item_id'] ?? null))
                ->values();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => __('At least one receipt item is required.'),
                ]);
            }

            $reorderItems = $purchaseRequest->items->keyBy('id');

            $receipt = PurchaseReceipt::create([
                'receipt_number' => $this->documentNumberService->next('purchase_receipt', scope: (string) $purchaseRequest->site_id, prefix: 'GRN'),
                'site_id' => $purchaseRequest->site_id,
                'store_id' => $purchaseRequest->store_id,
                'supplier_id' => $data['supplier_id'] ?? $purchaseRequest->supplier_id,
                'purchase_request_id' => $purchaseRequest->id,
                'supplier_reference' => $data['supplier_reference'] ?? null,
                'supplier_invoice_number' => $data['supplier_invoice_number'] ?? null,
                'idempotency_key' => $data['idempotency_key'] ?? null,
                'received_date' => $data['received_date'],
                'received_by' => $actorId,
                'approved_by' => $actorId,
                'approved_at' => now(),
                'remarks' => $data['remarks'] ?? null,
            ]);

            $processedAny = false;

            $items->each(function (array $itemData) use ($reorderItems, $purchaseRequest, $receipt, $actorId, $data, &$processedAny) {
                /** @var PurchaseReorderItem|null $reorderItem */
                $reorderItem = PurchaseReorderItem::query()
                    ->where('purchase_reorder_request_id', $purchaseRequest->id)
                    ->whereKey($itemData['purchase_reorder_item_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $reorderItem || ! $reorderItems->has($reorderItem->id)) {
                    throw ValidationException::withMessages([
                        'items' => __('One or more receipt items do not belong to the selected reorder request.'),
                    ]);
                }

                $accepted = BigDecimal::of((string) ($itemData['accepted_quantity'] ?? '0'))->toScale(3);
                $rejected = BigDecimal::of((string) ($itemData['rejected_quantity'] ?? '0'))->toScale(3);
                $damaged = BigDecimal::of((string) ($itemData['damaged_quantity'] ?? '0'))->toScale(3);
                $processed = $accepted->plus($rejected)->plus($damaged);

                if ($processed->isLessThanOrEqualTo(BigDecimal::zero())) {
                    return;
                }

                $remaining = BigDecimal::of($reorderItem->remainingQuantity());

                if ($processed->isGreaterThan($remaining)) {
                    throw ValidationException::withMessages([
                        'items' => __('Received quantities exceed the remaining authorized quantity for :material.', [
                            'material' => $reorderItem->material?->material_name ?? __('the selected material'),
                        ]),
                    ]);
                }

                $unitCost = BigDecimal::of((string) $itemData['actual_unit_cost'])->toScale(4);
                $lineCost = $accepted
                    ->multipliedBy($unitCost)
                    ->toScale(4, RoundingMode::HALF_UP);

                $receiptItem = PurchaseReceiptItem::create([
                    'purchase_receipt_id' => $receipt->id,
                    'purchase_reorder_item_id' => $reorderItem->id,
                    'material_id' => $reorderItem->material_id,
                    'accepted_quantity' => (string) $accepted,
                    'rejected_quantity' => (string) $rejected,
                    'damaged_quantity' => (string) $damaged,
                    'actual_unit_cost' => (string) $unitCost,
                    'total_cost' => (string) $lineCost,
                    'remarks' => $itemData['remarks'] ?? null,
                ]);

                $reorderItem->update([
                    'accepted_quantity_total' => (string) BigDecimal::of((string) $reorderItem->accepted_quantity_total)->plus($accepted)->toScale(3),
                    'rejected_quantity_total' => (string) BigDecimal::of((string) $reorderItem->rejected_quantity_total)->plus($rejected)->toScale(3),
                    'damaged_quantity_total' => (string) BigDecimal::of((string) $reorderItem->damaged_quantity_total)->plus($damaged)->toScale(3),
                ]);

                if ($accepted->isGreaterThan(BigDecimal::zero())) {
                    $this->inventoryLedgerService->recordTransaction([
                        'site_id' => $purchaseRequest->site_id,
                        'store_id' => $purchaseRequest->store_id,
                        'material_id' => $reorderItem->material_id,
                        'transaction_type' => InventoryTransactionType::PurchaseReceipt,
                        'transaction_date' => now()->setDateFrom($receipt->received_date),
                        'quantity_in' => (string) $accepted,
                        'unit_cost' => (string) $unitCost,
                        'supplier_id' => $receipt->supplier_id,
                        'reference_type' => PurchaseReceipt::class,
                        'reference_id' => $receipt->id,
                        'reason' => __('Purchase receipt'),
                        'remarks' => $receiptItem->remarks ?? $data['remarks'] ?? null,
                        'created_by' => $actorId,
                        'approved_by' => $actorId,
                        'approved_at' => now(),
                    ]);
                }

                $processedAny = true;
            });

            if (! $processedAny) {
                throw ValidationException::withMessages([
                    'items' => __('At least one item must contain accepted, rejected, or damaged quantity.'),
                ]);
            }

            $purchaseRequest->refresh()->load('items');
            $isFullyProcessed = $purchaseRequest->items->every(
                fn (PurchaseReorderItem $item) => BigDecimal::of($item->remainingQuantity())->isLessThanOrEqualTo(BigDecimal::zero())
            );

            $purchaseRequest->update([
                'status' => $isFullyProcessed ? PurchaseRequestStatus::Closed->value : PurchaseRequestStatus::Purchased->value,
                'purchased_at' => $purchaseRequest->purchased_at ?? now(),
                'closed_at' => $isFullyProcessed ? now() : null,
            ]);

            return $receipt->fresh(['site.project', 'store', 'supplier', 'purchaseRequest.items.material.unit', 'receiver', 'approver', 'items.material', 'attachments']);
        });
    }
}
