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
        $storeRv = SiteStore::query()->where('store_code', 'STR-RVA-TEMP')->first();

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

        $rebar = Material::query()->where('material_code', 'MAT-STL-001')->first();
        $props = Material::query()->where('material_code', 'MAT-FRM-003')->first();
        $cement = Material::query()->where('material_code', 'MAT-CEM-001')->first();
        $conduit = Material::query()->where('material_code', 'MAT-MEP-001')->first();

        // -------------------------------------------------------------
        // 1. Completed Transfer: Metro Tower Main -> Formwork Depot
        // -------------------------------------------------------------
        if ($rebar && $props) {
            $tr1 = $service->create([
                'source_site_id' => $siteA->id,
                'source_store_id' => $storeA->id,
                'destination_site_id' => $siteB->id,
                'destination_store_id' => $storeB->id,
                'transfer_date' => now()->subDays(3)->toDateString(),
                'remarks' => 'Transfer of rebar and staging props to upper structure startup depot.',
                'items' => [
                    [
                        'material_id' => $rebar->id,
                        'quantity_requested' => '1000.000',
                        'remarks' => '16mm rebar bundles.',
                    ],
                    [
                        'material_id' => $props->id,
                        'quantity_requested' => '40.000',
                        'remarks' => 'Heavy duty acrow props.',
                    ],
                ],
            ], $inventoryManager->id);

            // Submit for approval
            $tr1 = $service->submitForApproval($tr1, $inventoryManager);

            // Step 1: Site Manager approves
            $approval1 = $tr1->approvalRequests()->latest('id')->first();
            if ($approval1) {
                $approval1 = $approvalService->approve($approval1, $siteManager, 'Transfer verified against upper structure staging schedule.');
                $approval1 = $approvalService->approve($approval1, $siteOfficeAdmin, 'Approved inter-site stock allocation.');
                $transferApprovalService->syncFromApprovalRequest($approval1, $siteOfficeAdmin->id);
            }

            $tr1->refresh();

            // Set approved quantities
            $itemsMap1 = $tr1->items->keyBy('material_id');
            $tr1 = $service->approve($tr1, [
                'remarks' => 'Approved full requested quantity.',
                'items' => [
                    ['material_transfer_item_id' => $itemsMap1[$rebar->id]->id, 'quantity_approved' => '1000.000'],
                    ['material_transfer_item_id' => $itemsMap1[$props->id]->id, 'quantity_approved' => '40.000'],
                ],
            ], $siteManager);

            // Dispatch
            $tr1 = $service->dispatch($tr1, [
                'vehicle_number' => 'Dhaka Metro-Ta 11-4589',
                'driver_name' => 'Kalam Mia',
                'driver_phone' => '01722000088',
                'remarks' => 'Loaded onto flatbed truck. Chalan #TR-0045 signed.',
                'items' => [
                    ['material_transfer_item_id' => $itemsMap1[$rebar->id]->id, 'quantity_dispatched' => '1000.000'],
                    ['material_transfer_item_id' => $itemsMap1[$props->id]->id, 'quantity_dispatched' => '40.000'],
                ],
            ], $inventoryManager);

            // Receive at destination
            $service->receive($tr1, [
                'received_by' => $inventoryManager->id,
                'remarks' => 'Goods received intact at Formwork Depot. Count verified.',
                'items' => [
                    [
                        'material_transfer_item_id' => $itemsMap1[$rebar->id]->id,
                        'quantity_received' => '1000.000',
                        'quantity_damaged' => '0.000',
                    ],
                    [
                        'material_transfer_item_id' => $itemsMap1[$props->id]->id,
                        'quantity_received' => '40.000',
                        'quantity_damaged' => '0.000',
                    ],
                ],
            ], $inventoryManager);
        }

        // -------------------------------------------------------------
        // 2. In-Transit Transfer: Metro Tower Main -> River View Temporary Store
        // -------------------------------------------------------------
        if ($storeRv && $cement) {
            $tr2 = $service->create([
                'source_site_id' => $siteA->id,
                'source_store_id' => $storeA->id,
                'destination_site_id' => $siteRv->id,
                'destination_store_id' => $storeRv->id,
                'transfer_date' => now()->toDateString(),
                'remarks' => 'Urgent cement stock transfer for boundary wall masonry.',
                'items' => [
                    [
                        'material_id' => $cement->id,
                        'quantity_requested' => '20.000',
                        'remarks' => '50kg PCC bags.',
                    ],
                ],
            ], $inventoryManager->id);

            $tr2 = $service->submitForApproval($tr2, $inventoryManager);
            $approval2 = $tr2->approvalRequests()->latest('id')->first();
            if ($approval2) {
                $approval2 = $approvalService->approve($approval2, $siteManager, 'Approved emergency support transfer.');
                $approval2 = $approvalService->approve($approval2, $siteOfficeAdmin, 'Approved logistically.');
                $transferApprovalService->syncFromApprovalRequest($approval2, $siteOfficeAdmin->id);
            }

            $tr2->refresh();
            $itemRv = $tr2->items->first();

            $tr2 = $service->approve($tr2, [
                'remarks' => 'Approved full 20 bags.',
                'items' => [
                    ['material_transfer_item_id' => $itemRv->id, 'quantity_approved' => '20.000'],
                ],
            ], $siteManager);

            $service->dispatch($tr2, [
                'vehicle_number' => 'Dhaka Metro-Ha 14-8821',
                'driver_name' => 'Rafiqul Islam',
                'driver_phone' => '01722000099',
                'remarks' => 'En route to Keraniganj site.',
                'items' => [
                    ['material_transfer_item_id' => $itemRv->id, 'quantity_dispatched' => '20.000'],
                ],
            ], $inventoryManager);
        }

        // -------------------------------------------------------------
        // 3. Pending Approval Transfer
        // -------------------------------------------------------------
        if ($conduit) {
            $tr3 = $service->create([
                'source_site_id' => $siteA->id,
                'source_store_id' => $storeA->id,
                'destination_site_id' => $siteB->id,
                'destination_store_id' => $storeB->id,
                'transfer_date' => now()->addDays(2)->toDateString(),
                'remarks' => 'Electrical conduits transfer for early site office wiring.',
                'items' => [
                    [
                        'material_id' => $conduit->id,
                        'quantity_requested' => '100.000',
                        'remarks' => '25mm PVC conduits.',
                    ],
                ],
            ], $inventoryManager->id);

            $service->submitForApproval($tr3, $inventoryManager);
        }

        // -------------------------------------------------------------
        // 4. Draft Transfer
        // -------------------------------------------------------------
        if ($props) {
            $service->create([
                'source_site_id' => $siteA->id,
                'source_store_id' => $storeA->id,
                'destination_site_id' => $siteB->id,
                'destination_store_id' => $storeB->id,
                'transfer_date' => now()->addDays(5)->toDateString(),
                'remarks' => 'Draft estimate for next week shuttering shift.',
                'items' => [
                    [
                        'material_id' => $props->id,
                        'quantity_requested' => '50.000',
                        'remarks' => 'Props.',
                    ],
                ],
            ], $inventoryManager->id);
        }

        $this->command?->info('✅ Material transfer seed data created.');
    }
}
