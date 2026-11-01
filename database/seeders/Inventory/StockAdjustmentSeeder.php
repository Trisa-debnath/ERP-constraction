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
        $storeMain = SiteStore::query()->where('store_code', 'STR-MTA-MAIN')->first();
        $storeMep = SiteStore::query()->where('store_code', 'STR-MTA-MEP')->first();
        $storeFrm = SiteStore::query()->where('store_code', 'STR-MTB-FRM')->first();
        $storeRv = SiteStore::query()->where('store_code', 'STR-RVA-TEMP')->first();

        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first() ?? User::query()->first();

        if (! $site || ! $storeMain || ! $inventoryManager) {
            $this->command?->warn('StockAdjustmentSeeder skipped — site, store, or inventory manager not found.');

            return;
        }

        if (StockAdjustment::query()->exists()) {
            return;
        }

        $service = app(StockAdjustmentService::class);

        $materials = Material::query()->get()->keyBy('material_code');

        $adjustmentsConfig = [
            // 1. Approved - Cement variance in Main Store
            [
                'store' => $storeMain,
                'date' => now()->subDays(14)->toDateString(),
                'reason' => 'Physical cycle count variance in Main Yard cement stacks',
                'remarks' => 'Count discrepancies verified against stack tally.',
                'status' => 'approved',
                'approval_remarks' => 'Reconciled with supplier delivery slips.',
                'items' => [
                    ['mat' => 'MAT-CEM-001', 'diff' => -2, 'reason' => 'Two torn bags during offloading.'],
                    ['mat' => 'MAT-STL-004', 'diff' => +5, 'reason' => 'Untagged binding wire roll found.'],
                ],
            ],
            // 2. Approved - Rebar offcut audit in Main Store
            [
                'store' => $storeMain,
                'date' => now()->subDays(12)->toDateString(),
                'reason' => 'Rebar stock audit after foundation BBS bending',
                'remarks' => 'Physical scale calibration adjustment.',
                'status' => 'approved',
                'approval_remarks' => 'Scale variance approved by site engineer.',
                'items' => [
                    ['mat' => 'MAT-STL-001', 'diff' => -15, 'reason' => 'Bending bench scrap offcuts discarded.'],
                ],
            ],
            // 3. Approved - Conduit pipe inspection in MEP Store
            [
                'store' => $storeMep,
                'date' => now()->subDays(10)->toDateString(),
                'reason' => 'Damaged PVC conduit lengths identified during racking audit',
                'remarks' => 'Broken bundles removed from active racks.',
                'status' => 'approved',
                'approval_remarks' => 'Damaged stock written off.',
                'items' => [
                    ['mat' => 'MAT-MEP-001', 'diff' => -8, 'reason' => 'Cracked conduit pipes from forklift bump.'],
                ],
            ],
            // 4. Approved - Sand moisture settlement in Main Yard
            [
                'store' => $storeMain,
                'date' => now()->subDays(9)->toDateString(),
                'reason' => 'Sand stockpile volumetric survey adjustment',
                'remarks' => 'Topographic volume measurement post-rain compaction.',
                'status' => 'approved',
                'approval_remarks' => 'Settlement factor calibrated.',
                'items' => [
                    ['mat' => 'MAT-AGG-001', 'diff' => -3, 'reason' => 'Moisture settlement and wash-off.'],
                ],
            ],
            // 5. Approved - Safety helmet issuance recount
            [
                'store' => $storeMain,
                'date' => now()->subDays(8)->toDateString(),
                'reason' => 'PPE storage inventory audit',
                'remarks' => 'Carton count correction.',
                'status' => 'approved',
                'approval_remarks' => 'Extra helmets tagged and inventoried.',
                'items' => [
                    ['mat' => 'MAT-PPE-001', 'diff' => +4, 'reason' => 'Extra 4 units found inside safety crate.'],
                ],
            ],
            // 6. Rejected - Shuttering ply discrepancy in Formwork Depot
            [
                'store' => $storeFrm ?? $storeMain,
                'date' => now()->subDays(7)->toDateString(),
                'reason' => 'Claimed missing plywood sheets',
                'remarks' => 'Storekeeper reported 12 sheets missing.',
                'status' => 'rejected',
                'approval_remarks' => 'Sheets were found deployed at Level 2 slab deck; not missing.',
                'items' => [
                    ['mat' => 'MAT-FRM-001', 'diff' => -12, 'reason' => 'Presumed lost during night shift.'],
                ],
            ],
            // 7. Rejected - Stone chips volumetric dispute
            [
                'store' => $storeMain,
                'date' => now()->subDays(6)->toDateString(),
                'reason' => 'Aggregate bunker estimate adjustment',
                'remarks' => 'Visual estimation adjustment request.',
                'status' => 'rejected',
                'approval_remarks' => 'Requires proper total station survey before adjusting bulk aggregate.',
                'items' => [
                    ['mat' => 'MAT-AGG-002', 'diff' => -5, 'reason' => 'Visual bunker estimate.'],
                ],
            ],
            // 8. Pending - Acrow props count in Formwork Store
            [
                'store' => $storeFrm ?? $storeMain,
                'date' => now()->subDays(4)->toDateString(),
                'reason' => 'Staging props monthly audit',
                'remarks' => 'Physical count vs system inventory verification.',
                'status' => 'pending',
                'items' => [
                    ['mat' => 'MAT-FRM-002', 'diff' => -2, 'reason' => 'Thread jammed props sent to repair bay.'],
                ],
            ],
            // 9. Pending - Electrical cable roll length calibration in MEP Store
            [
                'store' => $storeMep ?? $storeMain,
                'date' => now()->subDays(3)->toDateString(),
                'reason' => 'Sub-main power cable partial roll remeasuring',
                'remarks' => 'Remaining drum length verification.',
                'status' => 'pending',
                'items' => [
                    ['mat' => 'MAT-MEP-002', 'diff' => -10, 'reason' => 'Drum core length discrepancy.'],
                ],
            ],
            // 10. Pending - Bricks breakage audit in River View / Main Store
            [
                'store' => $storeRv ?? $storeMain,
                'date' => now()->subDays(2)->toDateString(),
                'reason' => 'First class clay bricks handling breakage',
                'remarks' => 'Stack sorting after rain.',
                'status' => 'pending',
                'items' => [
                    ['mat' => 'MAT-MSN-001', 'diff' => -50, 'reason' => 'Broken bats separated for road sub-base.'],
                ],
            ],
            // 11. Pending - Solid concrete blocks count
            [
                'store' => $storeMain,
                'date' => now()->subDay()->toDateString(),
                'reason' => 'Boundary wall blockwork stockpile audit',
                'remarks' => 'Weekly cycle check.',
                'status' => 'pending',
                'items' => [
                    ['mat' => 'MAT-MSN-002', 'diff' => +8, 'reason' => 'Supplier sent extra over-count on pallet.'],
                ],
            ],
        ];

        foreach ($adjustmentsConfig as $cfg) {
            $store = $cfg['store'];
            $itemsPayload = [];

            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['mat']] ?? null;
                if (! $mat) {
                    continue;
                }

                $stock = SiteMaterialStock::query()
                    ->where('store_id', $store->id)
                    ->where('material_id', $mat->id)
                    ->first();

                $currentQty = (float) ($stock?->current_balance ?? 100);
                $countedQty = max(0, $currentQty + $item['diff']);

                // Ensure variance is non-zero
                if ($countedQty == $currentQty) {
                    $countedQty += 1;
                }

                $itemsPayload[] = [
                    'material_id' => $mat->id,
                    'counted_quantity' => (string) $countedQty,
                    'reason' => $item['reason'],
                ];
            }

            if (empty($itemsPayload)) {
                continue;
            }

            $adj = $service->create([
                'site_id' => $store->site_id,
                'store_id' => $store->id,
                'adjustment_date' => $cfg['date'],
                'reason' => $cfg['reason'],
                'remarks' => $cfg['remarks'],
                'items' => $itemsPayload,
            ], $inventoryManager->id);

            if ($cfg['status'] === 'approved') {
                $service->approve($adj, $inventoryManager->id, $cfg['approval_remarks'] ?? 'Approved.');
            } elseif ($cfg['status'] === 'rejected') {
                $service->reject($adj, $inventoryManager->id, $cfg['approval_remarks'] ?? 'Rejected.');
            }
        }

        $this->command?->info('✅ Stock adjustments (11 records) seeded.');
    }
}
