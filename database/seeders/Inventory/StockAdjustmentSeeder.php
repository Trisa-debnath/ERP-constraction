<?php

namespace Database\Seeders\Inventory;

use App\Models\Material;
use App\Models\Site;
use App\Models\SiteMaterialStock;
use App\Models\SiteStore;
use App\Models\StockAdjustment;
use App\Models\User;
use App\Modules\Inventory\Services\StockAdjustmentService;
use Illuminate\Database\Seeder;

class StockAdjustmentSeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first();
        $store = SiteStore::query()->where('store_code', 'STR-MTA-MAIN')->first();
        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first() ?? User::query()->first();

        if (! $site || ! $store || ! $inventoryManager) {
            $this->command?->warn('StockAdjustmentSeeder skipped — site, store, or inventory manager not found.');

            return;
        }

        if (StockAdjustment::query()->exists()) {
            return;
        }

        $adjustmentService = app(StockAdjustmentService::class);

        $cement = Material::query()->where('material_code', 'MAT-CEM-001')->first();
        $wire = Material::query()->where('material_code', 'MAT-STL-004')->first();

        if ($cement && $wire) {
            $stockCement = SiteMaterialStock::query()->where('store_id', $store->id)->where('material_id', $cement->id)->first();
            $stockWire = SiteMaterialStock::query()->where('store_id', $store->id)->where('material_id', $wire->id)->first();

            $cementCurrent = (float) ($stockCement?->current_balance ?? 35);
            $wireCurrent = (float) ($stockWire?->current_balance ?? 280);

            // 1. Approved Audit Adjustment
            $adj1 = $adjustmentService->create([
                'site_id' => $site->id,
                'store_id' => $store->id,
                'adjustment_date' => now()->subDays(5)->toDateString(),
                'reason' => 'Monthly physical inventory audit discrepancy resolution',
                'remarks' => 'Count discrepancies verified against physical stack count.',
                'items' => [
                    [
                        'material_id' => $cement->id,
                        'counted_quantity' => (string) max(0, $cementCurrent - 2),
                        'reason' => 'Two cement bags torn during handling and discarded.',
                    ],
                    [
                        'material_id' => $wire->id,
                        'counted_quantity' => (string) ($wireCurrent + 5),
                        'reason' => 'Found 5 kg untagged binding wire coil in rebar yard.',
                    ],
                ],
            ], $inventoryManager->id);

            $adjustmentService->approve($adj1, $inventoryManager->id, 'Discrepancies reconciled with store records.');
        }

        // 2. Pending Stock Adjustment for STR-MTA-MEP
        $mepStore = SiteStore::query()->where('store_code', 'STR-MTA-MEP')->first();
        $conduit = Material::query()->where('material_code', 'MAT-MEP-001')->first();

        if ($mepStore && $conduit) {
            $stockConduit = SiteMaterialStock::query()->where('store_id', $mepStore->id)->where('material_id', $conduit->id)->first();
            $conduitCurrent = (float) ($stockConduit?->current_balance ?? 320);

            $adjustmentService->create([
                'site_id' => $site->id,
                'store_id' => $mepStore->id,
                'adjustment_date' => now()->subDay()->toDateString(),
                'reason' => 'Damaged conduit lengths identified during racking inspection',
                'remarks' => 'Pending site manager sign-off for disposal.',
                'items' => [
                    [
                        'material_id' => $conduit->id,
                        'counted_quantity' => (string) max(0, $conduitCurrent - 8),
                        'reason' => 'Cracked conduit pipes damaged during scaffolding shift.',
                    ],
                ],
            ], $inventoryManager->id);
        }

        $this->command?->info('✅ Stock adjustments seeded.');
    }
}
