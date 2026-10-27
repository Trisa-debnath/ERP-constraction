<?php

namespace App\Modules\Purchasing\Services;

use App\Enums\InventoryTransactionType;
use App\Enums\PurchaseReturnStatus;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReceiptItem;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Modules\Inventory\Services\InventoryLedgerService;
use Brick\Math\BigDecimal;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseReturnService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
        private readonly InventoryLedgerService $inventoryLedgerService,
    ) {}

    public function create(array $data, int $actorId): PurchaseReturn
    {
        return DB::transaction(function () use ($data, $actorId) {
            $receipt = PurchaseReceipt::query()
                ->with(['items.material.unit', 'supplier', 'site', 'store'])
                ->lockForUpdate()
                ->findOrFail($data['purchase_receipt_id']);

            $existingReturn = PurchaseReturn::query()
                ->where('purchase_receipt_id', $receipt->id)
                ->where('status', PurchaseReturnStatus::Completed->value)
                ->exists();

            if ($existingReturn) {
                throw ValidationException::withMessages([
                    'purchase_receipt_id' => __('This purchase receipt has already been fully returned.'),
                ]);
            }

            $receiptItems = $receipt->items->keyBy('id');

            $return = PurchaseReturn::create([
                'return_number' => $this->nextReturnNumber(),
                'purchase_receipt_id' => $receipt->id,
                'site_id' => $receipt->site_id,
                'store_id' => $receipt->store_id,
                'supplier_id' => $receipt->supplier_id,
                'requested_by' => $actorId,
                'status' => PurchaseReturnStatus::Draft->value,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $items = collect($data['items'])
                ->filter(fn (array $item) => filled($item['purchase_receipt_item_id'] ?? null))
                ->values();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => __('At least one return item is required.'),
                ]);
            }

            foreach ($items as $itemData) {
                $receiptItem = $receiptItems->get((int) $itemData['purchase_receipt_item_id']);

                if (! $receiptItem) {
                    throw ValidationException::withMessages([
                        'items' => __('One or more items do not belong to this receipt.'),
                    ]);
                }

                $quantity = BigDecimal::of((string) ($itemData['quantity_returned'] ?? '0'))->toScale(3);

                if ($quantity->isLessThanOrEqualTo(BigDecimal::zero())) {
                    continue;
                }

                if ($quantity->isGreaterThan(BigDecimal::of((string) $receiptItem->accepted_quantity))) {
                    throw ValidationException::withMessages([
                        'items' => __('Return quantity cannot exceed the accepted quantity for :material.', [
                            'material' => $receiptItem->material?->material_name ?? __('the selected material'),
                        ]),
                    ]);
                }

                PurchaseReturnItem::create([
                    'purchase_return_id' => $return->id,
                    'purchase_receipt_item_id' => $receiptItem->id,
                    'material_id' => $receiptItem->material_id,
                    'quantity_returned' => (string) $quantity,
                    'remarks' => $itemData['remarks'] ?? null,
                ]);
            }

            return $return->fresh(['receipt.site.project', 'receipt.store', 'receipt.supplier', 'site', 'store', 'supplier', 'requester', 'items.material.unit']);
        });
    }

    public function submitForApproval(PurchaseReturn $return, \App\Models\User $actor): PurchaseReturn
    {
        if ($return->status !== PurchaseReturnStatus::Draft) {
            throw ValidationException::withMessages([
                'status' => __('Only draft returns can be submitted.'),
            ]);
        }

        $return->update([
            'status' => PurchaseReturnStatus::PendingApproval->value,
            'submitted_at' => now(),
        ]);

        return $this->freshReturn($return);
    }

    public function approve(PurchaseReturn $return, \App\Models\User $actor): PurchaseReturn
    {
        return DB::transaction(function () use ($return, $actor) {
            $return = $this->lockReturn($return);

            if ($return->status !== PurchaseReturnStatus::PendingApproval) {
                throw ValidationException::withMessages([
                    'status' => __('Only pending returns can be approved.'),
                ]);
            }

            $return->load('items.receiptItem.material');

            foreach ($return->items as $item) {
                $quantity = BigDecimal::of((string) $item->quantity_returned)->toScale(3);

                if ($quantity->isLessThanOrEqualTo(BigDecimal::zero())) {
                    continue;
                }

                $this->inventoryLedgerService->recordTransaction([
                    'site_id' => $return->site_id,
                    'store_id' => $return->store_id,
                    'material_id' => $item->material_id,
                    'transaction_type' => InventoryTransactionType::PurchaseReturn,
                    'transaction_date' => now(),
                    'quantity_out' => (string) $quantity,
                    'reference_type' => PurchaseReturn::class,
                    'reference_id' => $return->id,
                    'reason' => __('Purchase return to supplier'),
                    'remarks' => $item->remarks ?? $return->remarks,
                    'created_by' => $actor->id,
                    'approved_by' => $actor->id,
                    'approved_at' => now(),
                ]);
            }

            $return->update([
                'status' => PurchaseReturnStatus::Completed->value,
                'approved_by' => $actor->id,
                'approved_at' => now(),
                'completed_by' => $actor->id,
                'completed_at' => now(),
            ]);

            return $this->freshReturn($return);
        });
    }

    public function cancel(PurchaseReturn $return, \App\Models\User $actor, ?string $remarks = null): PurchaseReturn
    {
        if ($return->status !== PurchaseReturnStatus::PendingApproval) {
            throw ValidationException::withMessages([
                'status' => __('Only pending returns can be cancelled.'),
            ]);
        }

        $return->update([
            'status' => PurchaseReturnStatus::Cancelled->value,
            'remarks' => $remarks ?? $return->remarks,
        ]);

        return $this->freshReturn($return);
    }

    private function nextReturnNumber(): string
    {
        return $this->documentNumberService->next('purchase_return', scope: '', prefix: 'PRT');
    }

    private function lockReturn(PurchaseReturn $return): PurchaseReturn
    {
        return PurchaseReturn::query()
            ->with(['items.receiptItem.material', 'receipt', 'site', 'store', 'supplier', 'requester'])
            ->lockForUpdate()
            ->findOrFail($return->id);
    }

    private function freshReturn(PurchaseReturn $return): PurchaseReturn
    {
        return PurchaseReturn::query()->with([
            'receipt.site.project',
            'receipt.store',
            'receipt.supplier',
            'site',
            'store',
            'supplier',
            'requester',
            'approver',
            'completer',
            'items.material.unit',
            'items.receiptItem',
        ])->findOrFail($return->id);
    }
}
