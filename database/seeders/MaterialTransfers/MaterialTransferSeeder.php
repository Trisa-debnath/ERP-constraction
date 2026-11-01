<?php

namespace Database\Seeders\MaterialTransfers;

use App\Models\ApprovalRequest;
use App\Models\Material;
use App\Models\MaterialTransfer;
use App\Models\Site;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\MaterialTransfers\Services\MaterialTransferApprovalService;
use App\Modules\MaterialTransfers\Services\MaterialTransferService;
use Illuminate\Database\Seeder;

class MaterialTransferSeeder extends Seeder
{
    public function run(): void
    {
        $siteA = Site::query()->where('site_code', 'SITE-MT-A')->first();
        $siteB = Site::query()->where('site_code', 'SITE-MT-B')->first();
        $siteRv = Site::query()->where('site_code', 'SITE-RV-A')->first();

        $storeA = SiteStore::query()->where('store_code', 'STR-MTA-MAIN')->first();
        $storeB = SiteStore::query()->where('store_code', 'STR-MTB-FRM')->first();
        $storeMep = SiteStore::query()->where('store_code', 'STR-MTA-MEP')->first() ?? $storeA;
        $storeRv = SiteStore::query()->where('store_code', 'STR-RVA-TEMP')->first() ?? $storeA;

        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $inventoryManager;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $inventoryManager;

        if (! $siteA || ! $siteB || ! $storeA || ! $storeB || ! $inventoryManager) {
            $this->command?->warn('MaterialTransferSeeder skipped — sites or stores not found.');

            return;
        }

        if (MaterialTransfer::query()->exists()) {
            return;
        }

        $service = app(MaterialTransferService::class);
        $approvalService = app(ApprovalRequestService::class);
        $transferApprovalService = app(MaterialTransferApprovalService::class);
        $materials = Material::query()->get()->keyBy('material_code');

        $transfersConfig = [
            // 1. Completed: Main Store -> Formwork Depot (Rebar & Props)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteB, 'dst_store' => $storeB,
                'days_ago' => 12, 'remarks' => 'Transfer of rebar and staging props to upper structure startup depot.',
                'items' => [
                    ['code' => 'MAT-STL-001', 'qty' => '500.000', 'note' => '16mm rebar bundles.'],
                    ['code' => 'MAT-FRM-003', 'qty' => '20.000', 'note' => 'Heavy duty acrow props.'],
                ],
                'status' => 'received',
                'vehicle' => 'Dhaka Metro-Ta 11-4589', 'driver' => 'Kalam Mia', 'phone' => '01722000088',
            ],
            // 2. Completed: Main Store -> River View (Cement)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteRv, 'dst_store' => $storeRv,
                'days_ago' => 10, 'remarks' => 'Emergency cement support for boundary wall foundation.',
                'items' => [
                    ['code' => 'MAT-CEM-001', 'qty' => '20.000', 'note' => '50kg PCC bags.'],
                ],
                'status' => 'received',
                'vehicle' => 'Dhaka Metro-Ha 14-8821', 'driver' => 'Rafiqul Islam', 'phone' => '01722000099',
            ],
            // 3. Completed: Formwork Depot -> Main Store (Scaffolding Pipes)
            [
                'src_site' => $siteB, 'src_store' => $storeB, 'dst_site' => $siteA, 'dst_store' => $storeA,
                'days_ago' => 9, 'remarks' => 'Surplus scaffolding pipes returned to main yard.',
                'items' => [
                    ['code' => 'MAT-FRM-002', 'qty' => '30.000', 'note' => '6m steel pipes.'],
                ],
                'status' => 'received',
                'vehicle' => 'Dhaka Metro-Ta 11-4589', 'driver' => 'Kalam Mia', 'phone' => '01722000088',
            ],
            // 4. Completed: Main Store -> MEP Store (Wire rolls)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteA, 'dst_store' => $storeMep,
                'days_ago' => 8, 'remarks' => 'Internal transfer of binding wire for electrical conduit ties.',
                'items' => [
                    ['code' => 'MAT-STL-004', 'qty' => '15.000', 'note' => 'Binding wire.'],
                ],
                'status' => 'received',
                'vehicle' => 'Site Yard Trolley #02', 'driver' => 'Al-Amin Khan', 'phone' => '01722000012',
            ],
            // 5. Completed: Main Store -> River View (Clay Bricks)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteRv, 'dst_store' => $storeRv,
                'days_ago' => 7, 'remarks' => 'First class bricks transfer for guard room construction.',
                'items' => [
                    ['code' => 'MAT-MSN-001', 'qty' => '1000.000', 'note' => 'Clay bricks.'],
                ],
                'status' => 'received',
                'vehicle' => 'Dhaka Metro-Ta 11-4589', 'driver' => 'Kalam Mia', 'phone' => '01722000088',
            ],
            // 6. Completed: Main Store -> Formwork Depot (Marine Plywood)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteB, 'dst_store' => $storeB,
                'days_ago' => 6, 'remarks' => 'Film-faced plywood transfer for upper structure mock-up.',
                'items' => [
                    ['code' => 'MAT-FRM-001', 'qty' => '25.000', 'note' => '18mm ply.'],
                ],
                'status' => 'received',
                'vehicle' => 'Dhaka Metro-Ha 14-8821', 'driver' => 'Rafiqul Islam', 'phone' => '01722000099',
            ],
            // 7. In-Transit: Main Store -> River View (Coarse Sand)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteRv, 'dst_store' => $storeRv,
                'days_ago' => 2, 'remarks' => 'Sylhet sand dispatched via 10-ton tipper.',
                'items' => [
                    ['code' => 'MAT-AGG-001', 'qty' => '8.000', 'note' => 'Coarse sand.'],
                ],
                'status' => 'in_transit',
                'vehicle' => 'Dhaka Metro-Ta 11-4589', 'driver' => 'Kalam Mia', 'phone' => '01722000088',
            ],
            // 8. In-Transit: MEP Store -> Upper Structure Depot (Conduits)
            [
                'src_site' => $siteA, 'src_store' => $storeMep, 'dst_site' => $siteB, 'dst_store' => $storeB,
                'days_ago' => 1, 'remarks' => 'Electrical conduits for level 1 slab embedment.',
                'items' => [
                    ['code' => 'MAT-MEP-001', 'qty' => '80.000', 'note' => 'PVC conduits.'],
                ],
                'status' => 'in_transit',
                'vehicle' => 'Pickup Metro-Tha 12-4411', 'driver' => 'Dulal Mia', 'phone' => '01722000033',
            ],
            // 9. In-Transit: Main Store -> Upper Structure Depot (Safety Helmets)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteB, 'dst_store' => $storeB,
                'days_ago' => 1, 'remarks' => 'Safety helmets for newly deployed upper structure scaffolding crew.',
                'items' => [
                    ['code' => 'MAT-PPE-001', 'qty' => '15.000', 'note' => 'Safety helmets.'],
                ],
                'status' => 'in_transit',
                'vehicle' => 'Site Utility Van #01', 'driver' => 'Mominul Islam', 'phone' => '01722000044',
            ],
            // 10. Pending Approval: Main Store -> River View (Stone chips)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteRv, 'dst_store' => $storeRv,
                'days_ago' => 2, 'remarks' => 'Stone aggregate transfer for septic tank slab.',
                'items' => [
                    ['code' => 'MAT-AGG-002', 'qty' => '6.000', 'note' => '20mm stone chips.'],
                ],
                'status' => 'pending',
            ],
            // 11. Pending Approval: MEP Store -> Upper Structure (Cables)
            [
                'src_site' => $siteA, 'src_store' => $storeMep, 'dst_site' => $siteB, 'dst_store' => $storeB,
                'days_ago' => 1, 'remarks' => 'Temporary power cables for mast hoist elevator.',
                'items' => [
                    ['code' => 'MAT-MEP-002', 'qty' => '100.000', 'note' => 'Cables.'],
                ],
                'status' => 'pending',
            ],
            // 12. Pending Approval: Formwork Depot -> River View (Acrow Props)
            [
                'src_site' => $siteB, 'src_store' => $storeB, 'dst_site' => $siteRv, 'dst_store' => $storeRv,
                'days_ago' => 1, 'remarks' => 'Supporting props for temporary camp roof.',
                'items' => [
                    ['code' => 'MAT-FRM-003', 'qty' => '15.000', 'note' => 'Props.'],
                ],
                'status' => 'pending',
            ],
            // 13. Draft Transfer: Main Store -> Upper Structure (10mm rebar)
            [
                'src_site' => $siteA, 'src_store' => $storeA, 'dst_site' => $siteB, 'dst_store' => $storeB,
                'days_ago' => 0, 'remarks' => 'Draft estimate for stirrup bar bundle transfer.',
                'items' => [
                    ['code' => 'MAT-STL-003', 'qty' => '300.000', 'note' => '10mm rebar.'],
                ],
                'status' => 'draft',
            ],
            // 14. Draft Transfer: Formwork Depot -> Main Store (Surplus Plywood)
            [
                'src_site' => $siteB, 'src_store' => $storeB, 'dst_site' => $siteA, 'dst_store' => $storeA,
                'days_ago' => 0, 'remarks' => 'Draft request to return offcut plywood sheets.',
                'items' => [
                    ['code' => 'MAT-FRM-001', 'qty' => '10.000', 'note' => 'Plywood.'],
                ],
                'status' => 'draft',
            ],
        ];

        foreach ($transfersConfig as $cfg) {
            $itemsPayload = [];
            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['code']] ?? null;
                if (! $mat) {
                    continue;
                }
                $itemsPayload[] = [
                    'material_id' => $mat->id,
                    'quantity_requested' => $item['qty'],
                    'remarks' => $item['note'],
                ];
            }

            if (empty($itemsPayload)) {
                continue;
            }

            $tr = $service->create([
                'source_site_id' => $cfg['src_site']->id,
                'source_store_id' => $cfg['src_store']->id,
                'destination_site_id' => $cfg['dst_site']->id,
                'destination_store_id' => $cfg['dst_store']->id,
                'transfer_date' => now()->subDays($cfg['days_ago'])->toDateString(),
                'remarks' => $cfg['remarks'],
                'items' => $itemsPayload,
            ], $inventoryManager->id);

            if ($cfg['status'] === 'draft') {
                continue;
            }

            // Submit for approval
            $tr = $service->submitForApproval($tr, $inventoryManager);

            if ($cfg['status'] === 'pending') {
                continue;
            }

            // Step 1: Two-step approval
            $appReq = $tr->approvalRequests()->latest('id')->first();
            if ($appReq) {
                $appReq = $approvalService->approve($appReq, $siteManager, 'Transfer verified against staging schedule.');
                $appReq = $approvalService->approve($appReq, $siteOfficeAdmin, 'Approved inter-site stock allocation.');
                $transferApprovalService->syncFromApprovalRequest($appReq, $siteOfficeAdmin->id);
            }

            $tr->refresh();

            // Step 2: Record approved quantities
            $itemsMap = $tr->items->keyBy('material_id');
            $approveItems = [];
            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['code']];
                $approveItems[] = [
                    'material_transfer_item_id' => $itemsMap[$mat->id]->id,
                    'quantity_approved' => $item['qty'],
                ];
            }

            $tr = $service->approve($tr, [
                'remarks' => 'Approved full requested quantity.',
                'items' => $approveItems,
            ], $siteManager);

            // Step 3: Dispatch
            $dispatchItems = [];
            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['code']];
                $dispatchItems[] = [
                    'material_transfer_item_id' => $itemsMap[$mat->id]->id,
                    'quantity_dispatched' => $item['qty'],
                ];
            }

            $tr = $service->dispatch($tr, [
                'vehicle_number' => $cfg['vehicle'] ?? 'Dhaka Metro-Ta 11-4589',
                'driver_name' => $cfg['driver'] ?? 'Kalam Mia',
                'driver_phone' => $cfg['phone'] ?? '01722000088',
                'remarks' => 'Loaded onto flatbed truck. Physical chalan signed.',
                'items' => $dispatchItems,
            ], $inventoryManager);

            if ($cfg['status'] === 'in_transit') {
                continue;
            }

            // Step 4: Receive at destination
            $receiveItems = [];
            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['code']];
                $receiveItems[] = [
                    'material_transfer_item_id' => $itemsMap[$mat->id]->id,
                    'quantity_received' => $item['qty'],
                    'quantity_damaged' => '0.000',
                ];
            }

            $service->receive($tr, [
                'received_by' => $inventoryManager->id,
                'remarks' => 'Goods received intact at destination store. Count physically verified.',
                'items' => $receiveItems,
            ], $inventoryManager);
        }

        $this->command?->info('✅ Material transfers (14 records) seeded.');
    }
}
