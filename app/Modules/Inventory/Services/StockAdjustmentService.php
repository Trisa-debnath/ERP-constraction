<?php

namespace App\Modules\Inventory\Services;

use App\Enums\ApprovalDecision;
use App\Enums\InventoryTransactionType;
use App\Models\Material;
use App\Models\SiteMaterialStock;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Modules\Common\Exceptions\InvalidWorkflowTransitionException;
use Brick\Math\BigDecimal;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockAdjustmentService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
        private readonly InventoryLedgerService $inventoryLedgerService,
    ) {}

    public function create(array $data, int $actorId): StockAdjustment
    {
        return DB::transaction(function () use ($data, $actorId) {
            $adjustment = StockAdjustment::create([
                'adjustment_number' => $this->documentNumberService->next(
                    'stock_adjustment',
                    scope: (string) $data['site_id'],
                    prefix: 'ADJ',
                ),
                'site_id' => $data['site_id'],
                'store_id' => $data['store_id'],
                'adjustment_date' => $data['adjustment_date'],
                'reason' => $data['reason'],
                'status' => ApprovalDecision::Pending->value,
                'requested_by' => $actorId,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $items = $this->normalizeItems($data['items'] ?? [], (int) $data['store_id']);

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => __('At least one counted item with a non-zero variance is required.'),
                ]);
            }

            foreach ($items as $item) {
                StockAdjustmentItem::create([
                    'stock_adjustment_id' => $adjustment->id,
                    'material_id' => $item['material_id'],
                    'system_quantity' => $item['system_quantity'],
                    'counted_quantity' => $item['counted_quantity'],
                    'difference_quantity' => $item['difference_quantity'],
                    'adjustment_type' => $item['adjustment_type'],
                    'reason' => $item['reason'],
                ]);
            }

            return $adjustment->fresh(['site', 'store', 'requester', 'items.material.unit']);
        });
    }

    public function approve(StockAdjustment $adjustment, int $actorId, ?string $remarks = null): StockAdjustment
    {
        return DB::transaction(function () use ($adjustment, $actorId, $remarks) {
            $adjustment->refresh();

            if ($adjustment->status !== ApprovalDecision::Pending) {
                throw new InvalidWorkflowTransitionException(__('Only pending stock adjustments can be approved.'));
            }

            $adjustment->loadMissing(['items.material', 'store']);

            foreach ($adjustment->items as $item) {
                $difference = BigDecimal::of((string) $item->difference_quantity)->toScale(3);

                if ($difference->isGreaterThan(BigDecimal::zero())) {
                    $this->inventoryLedgerService->recordTransaction([
                        'site_id' => $adjustment->site_id,
                        'store_id' => $adjustment->store_id,
                        'material_id' => $item->material_id,
                        'transaction_type' => InventoryTransactionType::PositiveAdjustment,
                        'quantity_in' => (string) $difference->toScale(3),
                        'unit_cost' => $item->material->purchase_cost,
                        'reason' => $adjustment->reason,
                        'remarks' => $item->reason ?? $remarks,
                        'reference_type' => StockAdjustment::class,
                        'reference_id' => $adjustment->id,
                        'created_by' => $adjustment->requested_by,
                        'approved_by' => $actorId,
                        'approved_at' => now(),
                    ]);
                } elseif ($difference->isLessThan(BigDecimal::zero())) {
                    $this->inventoryLedgerService->recordTransaction([
                        'site_id' => $adjustment->site_id,
                        'store_id' => $adjustment->store_id,
                        'material_id' => $item->material_id,
                        'transaction_type' => InventoryTransactionType::NegativeAdjustment,
                        'quantity_out' => (string) $difference->negated()->toScale(3),
                        'unit_cost' => $item->material->purchase_cost,
                        'reason' => $adjustment->reason,
                        'remarks' => $item->reason ?? $remarks,
                        'reference_type' => StockAdjustment::class,
                        'reference_id' => $adjustment->id,
                        'created_by' => $adjustment->requested_by,
                        'approved_by' => $actorId,
                        'approved_at' => now(),
                    ]);
                }
            }

            $adjustment->update([
                'status' => ApprovalDecision::Approved,
                'approved_by' => $actorId,
                'approved_at' => now(),
                'remarks' => $remarks ?: $adjustment->remarks,
            ]);

            return $adjustment->fresh(['site', 'store', 'requester', 'approver', 'items.material.unit']);
        });
    }

    public function reject(StockAdjustment $adjustment, int $actorId, ?string $remarks = null): StockAdjustment
    {
        if ($adjustment->status !== ApprovalDecision::Pending) {
            throw new InvalidWorkflowTransitionException(__('Only pending stock adjustments can be rejected.'));
        }

        $adjustment->update([
            'status' => ApprovalDecision::Rejected,
            'approved_by' => $actorId,
            'approved_at' => now(),
            'remarks' => $remarks ?: $adjustment->remarks,
        ]);

        return $adjustment->fresh(['site', 'store', 'requester', 'approver', 'items.material.unit']);
    }

    private function normalizeItems(array $items, int $storeId): Collection
    {
        return collect($items)
            ->map(function (array $item) use ($storeId): ?array {
                if (! filled($item['material_id'] ?? null) || ! filled($item['counted_quantity'] ?? null)) {
                    return null;
                }

                $material = Material::query()->findOrFail($item['material_id']);
                $stock = SiteMaterialStock::query()
                    ->where('store_id', $storeId)
                    ->where('material_id', $material->id)
                    ->first();

                $systemQuantity = BigDecimal::of((string) ($stock?->quantity_on_hand ?? '0'))->toScale(3);
                $countedQuantity = BigDecimal::of((string) $item['counted_quantity'])->toScale(3);
                $difference = $countedQuantity->minus($systemQuantity);

                if ($difference->isZero()) {
                    return null;
                }

                return [
                    'material_id' => $material->id,
                    'system_quantity' => (string) $systemQuantity->toScale(3),
                    'counted_quantity' => (string) $countedQuantity->toScale(3),
                    'difference_quantity' => (string) $difference->toScale(3),
                    'adjustment_type' => $difference->isGreaterThan(BigDecimal::zero())
                        ? InventoryTransactionType::PositiveAdjustment->value
                        : InventoryTransactionType::NegativeAdjustment->value,
                    'reason' => $item['reason'] ?? null,
                ];
            })
            ->filter()
            ->values();
    }
}
