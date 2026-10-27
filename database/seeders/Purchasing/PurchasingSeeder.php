<?php

namespace Database\Seeders\Purchasing;

use App\Enums\PurchaseRequestStatus;
use App\Models\ApprovalRequest;
use App\Models\Material;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReorderRequest;
use App\Models\Site;
use App\Models\SiteStore;
use App\Models\Supplier;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Purchasing\Services\PurchaseReceiptService;
use App\Modules\Purchasing\Services\PurchaseReorderService;
use App\Modules\Purchasing\Services\PurchaseReturnService;
use Illuminate\Database\Seeder;

class PurchasingSeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first();
        $store = SiteStore::query()->where('store_code', 'STR-MTA-MAIN')->first();
        $mepStore = SiteStore::query()->where('store_code', 'STR-MTA-MEP')->first();

        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $inventoryManager;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $inventoryManager;

        if (! $site || ! $store || ! $inventoryManager) {
            $this->command?->warn('PurchasingSeeder skipped — site, store, or inventory manager not found.');

            return;
        }

        if (PurchaseReorderRequest::query()->exists()) {
            return;
        }

        $reorderService = app(PurchaseReorderService::class);
        $receiptService = app(PurchaseReceiptService::class);
        $returnService = app(PurchaseReturnService::class);
        $approvalService = app(ApprovalRequestService::class);

        $bsrm = Supplier::query()->where('supplier_code', 'SUP-BSRM')->first();
        $crown = Supplier::query()->where('supplier_code', 'SUP-CROWN')->first();
        $rfl = Supplier::query()->where('supplier_code', 'SUP-RFL')->first();

        $rebar16 = Material::query()->where('material_code', 'MAT-STL-001')->first();
        $rebar20 = Material::query()->where('material_code', 'MAT-STL-002')->first();
        $cementPcc = Material::query()->where('material_code', 'MAT-CEM-001')->first();
        $conduit = Material::query()->where('material_code', 'MAT-MEP-001')->first();
        $cable = Material::query()->where('material_code', 'MAT-MEP-002')->first();

        // -------------------------------------------------------------
        // 1. Fully Processed Reorder -> Approved -> Received (GRN) -> Partial Return
        // -------------------------------------------------------------
        if ($crown && $cementPcc) {
            $req1 = $reorderService->create([
                'site_id' => $site->id,
                'store_id' => $store->id,
                'supplier_id' => $crown->id,
                'required_date' => now()->subDays(10)->toDateString(),
                'remarks' => 'Urgent replenishment of Portland Cement for podium slab cast.',
                'items' => [
                    [
                        'material_id' => $cementPcc->id,
                        'supplier_id' => $crown->id,
                        'requested_quantity' => '150.000',
                        'estimated_unit_cost' => '540.0000',
                        'remarks' => '50kg bagged cement delivery.',
                    ],
                ],
            ], $inventoryManager->id);

            // Submit for authorization
            $req1 = $reorderService->submitForAuthorization($req1, $inventoryManager);

            // Step 1: Site Manager approves
            $approval1 = $req1->approvalRequests()->latest('id')->first();
            if ($approval1) {
                $approval1 = $approvalService->approve($approval1, $siteManager, 'Verified cement requirement against pour schedule.');
                // Step 2: Site Office Admin confirms
                $approval1 = $approvalService->approve($approval1, $siteOfficeAdmin, 'Budget approved against structural civil allocation.');
                $reorderService->syncFromApprovalRequest($approval1, $siteOfficeAdmin->id);
            }

            // Goods Receipt (GRN)
            $req1->refresh();
            $reorderItem1 = $req1->items->first();

            if ($reorderItem1) {
                $receipt1 = $receiptService->receive([
                    'purchase_reorder_request_id' => $req1->id,
                    'site_id' => $site->id,
                    'store_id' => $store->id,
                    'supplier_id' => $crown->id,
                    'received_date' => now()->subDays(6)->toDateString(),
                    'supplier_reference' => 'CHALAN-CRW-2026-4412',
                    'supplier_invoice_number' => 'INV-CRW-88901',
                    'remarks' => 'Received 150 bags; 10 bags damaged during transport/offloading.',
                    'items' => [
                        [
                            'purchase_reorder_item_id' => $reorderItem1->id,
                            'accepted_quantity' => '140.000',
                            'rejected_quantity' => '10.000',
                            'actual_unit_cost' => '540.0000',
                            'remarks' => '140 bags intact; 10 bags torn and returned.',
                        ],
                    ],
                ], $inventoryManager->id);

                // Process Purchase Return for rejected/damaged goods
                $receiptItem = $receipt1->items->first();
                if ($receiptItem) {
                    $return1 = $returnService->create([
                        'purchase_receipt_id' => $receipt1->id,
                        'remarks' => 'Returning 10 water-damaged cement bags back to Crown Cement transport truck.',
                        'items' => [
                            [
                                'purchase_receipt_item_id' => $receiptItem->id,
                                'quantity_returned' => '10.000',
                                'remarks' => 'Hardened lumps inside packaging.',
                            ],
                        ],
                    ], $inventoryManager->id);

                    $returnService->submitForApproval($return1, $inventoryManager);
                    $returnService->approve($return1, $siteManager);
                }
            }
        }

        // -------------------------------------------------------------
        // 2. Heavy Rebar Reorder -> Approved -> Received
        // -------------------------------------------------------------
        if ($bsrm && $rebar16 && $rebar20) {
            $req2 = $reorderService->create([
                'site_id' => $site->id,
                'store_id' => $store->id,
                'supplier_id' => $bsrm->id,
                'required_date' => now()->subDays(4)->toDateString(),
                'remarks' => '500W TMT Rebar lot for basement columns and shear wall reinforcement.',
                'items' => [
                    [
                        'material_id' => $rebar16->id,
                        'supplier_id' => $bsrm->id,
                        'requested_quantity' => '2500.000',
                        'estimated_unit_cost' => '98.5000',
                        'remarks' => '12-meter straight lengths.',
                    ],
                    [
                        'material_id' => $rebar20->id,
                        'supplier_id' => $bsrm->id,
                        'requested_quantity' => '3000.000',
                        'estimated_unit_cost' => '99.0000',
                        'remarks' => '12-meter straight lengths.',
                    ],
                ],
            ], $inventoryManager->id);

            $req2 = $reorderService->submitForAuthorization($req2, $inventoryManager);
            $approval2 = $req2->approvalRequests()->latest('id')->first();
            if ($approval2) {
                $approval2 = $approvalService->approve($approval2, $siteManager, 'Structural BBS verified.');
                $approval2 = $approvalService->approve($approval2, $siteOfficeAdmin, 'Approved against procurement L/C tranche.');
                $reorderService->syncFromApprovalRequest($approval2, $siteOfficeAdmin->id);
            }

            $req2->refresh();
            $itemsMap = $req2->items->keyBy('material_id');

            $receiptService->receive([
                'purchase_reorder_request_id' => $req2->id,
                'site_id' => $site->id,
                'store_id' => $store->id,
                'supplier_id' => $bsrm->id,
                'received_date' => now()->subDays(2)->toDateString(),
                'supplier_reference' => 'CHALAN-BSRM-7719',
                'supplier_invoice_number' => 'INV-BSRM-2026-051',
                'remarks' => 'Weighed at certified weighbridge. Test certificate BDS ISO 6935-2 attached.',
                'items' => [
                    [
                        'purchase_reorder_item_id' => $itemsMap[$rebar16->id]->id,
                        'accepted_quantity' => '2500.000',
                        'rejected_quantity' => '0.000',
                        'actual_unit_cost' => '98.5000',
                        'remarks' => 'Full quantity accepted.',
                    ],
                    [
                        'purchase_reorder_item_id' => $itemsMap[$rebar20->id]->id,
                        'accepted_quantity' => '3000.000',
                        'rejected_quantity' => '0.000',
                        'actual_unit_cost' => '99.0000',
                        'remarks' => 'Full quantity accepted.',
                    ],
                ],
            ], $inventoryManager->id);
        }

        // -------------------------------------------------------------
        // 3. Pending In-Review Reorder Request (MEP Materials)
        // -------------------------------------------------------------
        if ($mepStore && $rfl && $conduit && $cable) {
            $req3 = $reorderService->create([
                'site_id' => $site->id,
                'store_id' => $mepStore->id,
                'supplier_id' => $rfl->id,
                'required_date' => now()->addDays(5)->toDateString(),
                'remarks' => 'Basement B1 and B2 electrical conduit and sub-main cable lot.',
                'items' => [
                    [
                        'material_id' => $conduit->id,
                        'supplier_id' => $rfl->id,
                        'requested_quantity' => '400.000',
                        'estimated_unit_cost' => '45.0000',
                        'remarks' => '25mm rigid PVC conduits with couplings.',
                    ],
                    [
                        'material_id' => $cable->id,
                        'supplier_id' => $rfl->id,
                        'requested_quantity' => '500.000',
                        'estimated_unit_cost' => '88.0000',
                        'remarks' => '2.5 sq mm red/black/green rolls.',
                    ],
                ],
            ], $inventoryManager->id);

            $req3 = $reorderService->submitForAuthorization($req3, $inventoryManager);
            $approval3 = $req3->approvalRequests()->latest('id')->first();
            if ($approval3) {
                // Site manager approved, waiting for site office admin
                $approval3 = $approvalService->approve($approval3, $siteManager, 'MEP engineer drawings and quantities reviewed.');
                $reorderService->syncFromApprovalRequest($approval3, $siteManager->id);
            }
        }

        // -------------------------------------------------------------
        // 4. Draft Reorder Request for Upper Structure
        // -------------------------------------------------------------
        $siteB = Site::query()->where('site_code', 'SITE-MT-B')->first();
        $storeB = SiteStore::query()->where('store_code', 'STR-MTB-FRM')->first();
        $ply = Material::query()->where('material_code', 'MAT-FRM-001')->first();

        if ($siteB && $storeB && $ply) {
            $reorderService->create([
                'site_id' => $siteB->id,
                'store_id' => $storeB->id,
                'supplier_id' => $crown?->id,
                'required_date' => now()->addDays(14)->toDateString(),
                'remarks' => 'Preliminary draft requisition for tower floor formwork plywood.',
                'items' => [
                    [
                        'material_id' => $ply->id,
                        'supplier_id' => null,
                        'requested_quantity' => '100.000',
                        'estimated_unit_cost' => '2200.0000',
                        'remarks' => '18mm marine shuttering ply.',
                    ],
                ],
            ], $inventoryManager->id);
        }

        $this->command?->info('✅ Purchasing seed data created.');
    }
}
