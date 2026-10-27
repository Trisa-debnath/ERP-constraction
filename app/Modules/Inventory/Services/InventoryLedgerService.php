<?php

namespace App\Modules\Inventory\Services;

use App\Enums\InventoryTransactionType;
use App\Models\InventoryTransaction;
use App\Models\Material;
use App\Models\SiteMaterialStock;
use App\Models\SiteStore;
use App\Modules\Common\Documents\DocumentNumberService;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryLedgerService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
        private readonly InventoryAlertService $inventoryAlertService,
    ) {}

    public function recordOpeningBalance(array $data, int $actorId): InventoryTransaction
    {
        return $this->recordTransaction([
            'site_id' => (int) $data['site_id'],
            'store_id' => (int) $data['store_id'],
            'material_id' => (int) $data['material_id'],
            'supplier_id' => (int) $data['supplier_id'],
            'employee_id' => (int) $data['employee_id'],
            'transaction_type' => InventoryTransactionType::OpeningBalance,
            'quantity_in' => (string) $data['quantity'],
            'unit_cost' => $data['unit_cost'] ?? null,
            'remarks' => $data['remarks'] ?? null,
            'reason' => $data['reason'] ?? __('Opening balance'),
            'reorder_level' => $data['reorder_level'] ?? null,
            'maximum_stock_level' => $data['maximum_stock_level'] ?? null,
            'created_by' => $actorId,
            'approved_by' => $actorId,
            'approved_at' => now(),
        ]);
    }

    public function recordTransaction(array $data): InventoryTransaction
    {
        return DB::transaction(function () use ($data) {
            $store = SiteStore::query()->with('site')->findOrFail($data['store_id']);

            if ((int) $store->site_id !== (int) $data['site_id']) {
                throw ValidationException::withMessages([
                    'store_id' => __('The selected store does not belong to the selected site.'),
                ]);
            }

            $material = Material::query()->findOrFail($data['material_id']);
            $type = $data['transaction_type'] instanceof InventoryTransactionType
                ? $data['transaction_type']
                : InventoryTransactionType::from((string) $data['transaction_type']);

            $stock = SiteMaterialStock::query()
                ->where('store_id', $store->id)
                ->where('material_id', $material->id)
                ->lockForUpdate()
                ->first();

            if ($stock === null) {
                $stock = SiteMaterialStock::create([
                    'site_id' => $store->site_id,
                    'store_id' => $store->id,
                    'material_id' => $material->id,
                    'quantity_on_hand' => '0.000',
                    'quantity_reserved' => '0.000',
                    'reorder_level' => $data['reorder_level'] ?? $material->default_reorder_level ?? '0.000',
                    'maximum_stock_level' => $data['maximum_stock_level'] ?? $material->maximum_stock_level,
                    'average_cost' => $material->purchase_cost ?? '0.0000',
                ]);

                $stock = $stock->fresh();
            }

            $before = BigDecimal::of((string) $stock->quantity_on_hand)->toScale(3);
            $quantityIn = BigDecimal::of((string) ($data['quantity_in'] ?? '0'))->toScale(3);
            $quantityOut = BigDecimal::of((string) ($data['quantity_out'] ?? '0'))->toScale(3);
            $after = $before->plus($quantityIn)->minus($quantityOut);

            if ($after->isLessThan(BigDecimal::zero())) {
                throw ValidationException::withMessages([
                    'quantity' => __('This transaction would result in negative stock, which is not allowed.'),
                ]);
            }

            $unitCost = filled($data['unit_cost'] ?? null)
                ? BigDecimal::of((string) $data['unit_cost'])->toScale(4)
                : BigDecimal::of((string) ($stock->average_cost ?? '0'))->toScale(4);
            $averageCost = BigDecimal::of((string) ($stock->average_cost ?? '0'))->toScale(4);

            if ($type->isInbound() && $quantityIn->isGreaterThan(BigDecimal::zero()) && $after->isGreaterThan(BigDecimal::zero())) {
                $existingValue = $before->multipliedBy($averageCost);
                $incomingValue = $quantityIn->multipliedBy($unitCost);
                $averageCost = $existingValue
                    ->plus($incomingValue)
                    ->dividedBy($after, 4, RoundingMode::HALF_UP);
            }

            $stock->update([
                'quantity_on_hand' => (string) $after->toScale(3),
                'reorder_level' => $data['reorder_level'] ?? $stock->reorder_level,
                'maximum_stock_level' => array_key_exists('maximum_stock_level', $data)
                    ? $data['maximum_stock_level']
                    : $stock->maximum_stock_level,
                'average_cost' => (string) $averageCost->toScale(4),
                'last_transaction_at' => $data['transaction_date'] ?? now(),
            ]);

            $transaction = InventoryTransaction::create([
                'transaction_number' => $this->documentNumberService->next(
                    'inventory_transaction',
                    scope: (string) $store->site_id,
                    prefix: 'INV'.$store->site_id,
                ),
                'site_id' => $store->site_id,
                'store_id' => $store->id,
                'material_id' => $material->id,
                'transaction_type' => $type->value,
                'transaction_date' => $data['transaction_date'] ?? now(),
                'quantity_in' => (string) $quantityIn->toScale(3),
                'quantity_out' => (string) $quantityOut->toScale(3),
                'unit_cost' => (string) $unitCost->toScale(4),
                'total_cost' => $this->totalCost($quantityIn, $quantityOut, $unitCost),
                'balance_before' => (string) $before->toScale(3),
                'balance_after' => (string) $after->toScale(3),
                'reference_type' => $data['reference_type'] ?? null,
                'reference_id' => $data['reference_id'] ?? null,
                'supplier_id' => $data['supplier_id'] ?? null,
                'employee_id' => $data['employee_id'] ?? null,
                'reason' => $data['reason'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'created_by' => $data['created_by'],
                'approved_by' => $data['approved_by'] ?? null,
                'approved_at' => $data['approved_at'] ?? null,
            ]);

            $this->inventoryAlertService->syncForStock($stock->fresh());

            return $transaction->fresh(['site', 'store', 'material', 'creator', 'approver', 'supplier', 'employee']);
        });
    }

    private function totalCost(BigDecimal $quantityIn, BigDecimal $quantityOut, BigDecimal $unitCost): string
    {
        $quantity = $quantityIn->isGreaterThan(BigDecimal::zero()) ? $quantityIn : $quantityOut;

        return (string) $quantity
            ->multipliedBy($unitCost)
            ->toScale(4, RoundingMode::HALF_UP);
    }
}
