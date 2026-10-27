<?php

namespace Database\Seeders\Inventory;

use App\Models\InventoryTransaction;
use App\Models\Material;
use App\Models\SiteMaterialStock;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Inventory\Services\InventoryAlertService;
use App\Modules\Inventory\Services\InventoryLedgerService;
use Illuminate\Database\Seeder;

class InventoryStockSeeder extends Seeder
{
    public function run(): void
    {
        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first();

        if (! $inventoryManager) {
            $this->command?->warn('Inventory stock seeding skipped because the demo inventory manager was not found.');

            return;
        }

        $ledgerService = app(InventoryLedgerService::class);
        $alertService = app(InventoryAlertService::class);

        foreach ($this->openingBalanceData() as $row) {
            $store = SiteStore::query()->where('store_code', $row['store_code'])->first();
            $material = Material::query()->where('material_code', $row['material_code'])->first();

            if (! $store || ! $material) {
                continue;
            }

            $referenceId = abs(crc32($row['store_code'].'|'.$row['material_code'].'|opening'));

            $exists = InventoryTransaction::query()
                ->where('reference_type', 'inventory_seed')
                ->where('reference_id', $referenceId)
                ->exists();

            if (! $exists) {
                $ledgerService->recordTransaction([
                    'site_id' => $store->site_id,
                    'store_id' => $store->id,
                    'material_id' => $material->id,
                    'transaction_type' => 'opening_balance',
                    'quantity_in' => $row['quantity'],
                    'unit_cost' => $row['unit_cost'],
                    'reason' => 'Inventory seed opening balance',
                    'remarks' => $row['remarks'],
                    'reorder_level' => $row['reorder_level'],
                    'maximum_stock_level' => $row['maximum_stock_level'],
                    'reference_type' => 'inventory_seed',
                    'reference_id' => $referenceId,
                    'supplier_id' => null,
                    'created_by' => $inventoryManager->id,
                    'approved_by' => $inventoryManager->id,
                    'approved_at' => now(),
                ]);
            }

            $stock = SiteMaterialStock::query()
                ->where('store_id', $store->id)
                ->where('material_id', $material->id)
                ->first();

            if ($stock) {
                $alertService->syncForStock($stock);
            }
        }
    }

    private function openingBalanceData(): array
    {
        return [
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-CEM-001',
                'quantity' => '18.000',
                'unit_cost' => '8.9000',
                'reorder_level' => '25.000',
                'maximum_stock_level' => '150.000',
                'remarks' => 'Low cement balance for podium casting sequence.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-STL-001',
                'quantity' => '0.000',
                'unit_cost' => '0.9800',
                'reorder_level' => '500.000',
                'maximum_stock_level' => '4000.000',
                'remarks' => 'Rebar lot exhausted and pending urgent replenishment.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-MSN-001',
                'quantity' => '9500.000',
                'unit_cost' => '0.1200',
                'reorder_level' => '3000.000',
                'maximum_stock_level' => '8000.000',
                'remarks' => 'Brick stock stacked above normal yard plan after bulk delivery.',
            ],
            [
                'store_code' => 'STR-MTA-MEP',
                'material_code' => 'MAT-MEP-001',
                'quantity' => '160.000',
                'unit_cost' => '1.8500',
                'reorder_level' => '120.000',
                'maximum_stock_level' => '600.000',
                'remarks' => 'Healthy MEP conduit balance for basement rough-in.',
            ],
            [
                'store_code' => 'STR-MTB-FRM',
                'material_code' => 'MAT-CEM-001',
                'quantity' => '40.000',
                'unit_cost' => '9.1000',
                'reorder_level' => '25.000',
                'maximum_stock_level' => '120.000',
                'remarks' => 'Advance stock for upper structure startup.',
            ],
        ];
    }
}
