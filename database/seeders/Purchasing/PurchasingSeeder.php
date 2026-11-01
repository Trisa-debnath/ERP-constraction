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
        $siteA = Site::query()->where('site_code', 'SITE-MT-A')->first();
        $siteB = Site::query()->where('site_code', 'SITE-MT-B')->first() ?? $siteA;
        $siteRv = Site::query()->where('site_code', 'SITE-RV-A')->first() ?? $siteA;

        $storeMain = SiteStore::query()->where('store_code', 'STR-MTA-MAIN')->first();
        $storeMep = SiteStore::query()->where('store_code', 'STR-MTA-MEP')->first() ?? $storeMain;
        $storeFrm = SiteStore::query()->where('store_code', 'STR-MTB-FRM')->first() ?? $storeMain;
        $storeRv = SiteStore::query()->where('store_code', 'STR-RVA-TEMP')->first() ?? $storeMain;

        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $inventoryManager;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $inventoryManager;

        if (! $siteA || ! $storeMain || ! $inventoryManager) {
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

        $suppliers = Supplier::query()->get()->keyBy('supplier_code');
        $materials = Material::query()->get()->keyBy('material_code');

        // Configuration of 14 Reorders
        $reordersConfig = [
            // 1. Crown Cement -> Received -> Return
            [
                'site' => $siteA, 'store' => $storeMain, 'supplier' => $suppliers['SUP-CROWN'] ?? null,
                'days_ago' => 14, 'remarks' => 'Urgent replenishment of Portland Cement for podium slab cast.',
                'items' => [
                    ['code' => 'MAT-CEM-001', 'qty' => '150.000', 'cost' => '540.0000', 'note' => '50kg bags.'],
                ],
                'receive' => ['received_days_ago' => 10, 'chalan' => 'CHALAN-CRW-2026-4412', 'invoice' => 'INV-CRW-88901', 'accepted' => ['MAT-CEM-001' => '140.000'], 'rejected' => ['MAT-CEM-001' => '10.000']],
                'return' => ['return_qty' => '10.000', 'reason' => '10 bags had moisture hardening lumps inside packaging.', 'status' => 'approved'],
            ],
            // 2. BSRM Rebar -> Received -> Return
            [
                'site' => $siteA, 'store' => $storeMain, 'supplier' => $suppliers['SUP-BSRM'] ?? null,
                'days_ago' => 12, 'remarks' => '500W TMT Rebar lot for basement columns and shear wall reinforcement.',
                'items' => [
                    ['code' => 'MAT-STL-001', 'qty' => '2500.000', 'cost' => '98.5000', 'note' => '16mm 12-meter straight lengths.'],
                    ['code' => 'MAT-STL-002', 'qty' => '3000.000', 'cost' => '99.0000', 'note' => '20mm 12-meter straight lengths.'],
                ],
                'receive' => ['received_days_ago' => 8, 'chalan' => 'CHALAN-BSRM-7719', 'invoice' => 'INV-BSRM-2026-051', 'accepted' => ['MAT-STL-001' => '2500.000', 'MAT-STL-002' => '3000.000']],
                'return' => ['return_qty' => '50.000', 'return_mat' => 'MAT-STL-001', 'reason' => 'Surface rusted bundle returned to BSRM depot.', 'status' => 'approved'],
            ],
            // 3. Bashundhara Ready-Mix -> Received -> Return
            [
                'site' => $siteA, 'store' => $storeMain, 'supplier' => $suppliers['SUP-BASH'] ?? null,
                'days_ago' => 11, 'remarks' => 'Sylhet coarse sand supply for mortar and plaster.',
                'items' => [
                    ['code' => 'MAT-AGG-001', 'qty' => '80.000', 'cost' => '1200.0000', 'note' => 'FM 2.5 Sylhet sand.'],
                ],
                'receive' => ['received_days_ago' => 7, 'chalan' => 'CH-BASH-4401', 'invoice' => 'INV-BASH-9021', 'accepted' => ['MAT-AGG-001' => '80.000']],
                'return' => ['return_qty' => '5.000', 'reason' => 'Clay lumps and organic debris in bottom layer.', 'status' => 'approved'],
            ],
            // 4. RFL PVC Conduits -> Received -> Return
            [
                'site' => $siteA, 'store' => $storeMep, 'supplier' => $suppliers['SUP-RFL'] ?? null,
                'days_ago' => 10, 'remarks' => 'Basement electrical piping and conduit network.',
                'items' => [
                    ['code' => 'MAT-MEP-001', 'qty' => '300.000', 'cost' => '45.0000', 'note' => '25mm rigid PVC conduits.'],
                ],
                'receive' => ['received_days_ago' => 6, 'chalan' => 'CH-RFL-1902', 'invoice' => 'INV-RFL-6612', 'accepted' => ['MAT-MEP-001' => '300.000']],
                'return' => ['return_qty' => '15.000', 'reason' => '15 lengths cracked at bell ends.', 'status' => 'approved'],
            ],
            // 5. Eastern Cables -> Received -> Return
            [
                'site' => $siteA, 'store' => $storeMep, 'supplier' => $suppliers['SUP-EAST'] ?? null,
                'days_ago' => 9, 'remarks' => 'Lighting and power sub-main wiring.',
                'items' => [
                    ['code' => 'MAT-MEP-002', 'qty' => '400.000', 'cost' => '88.0000', 'note' => '2.5mm copper cable coils.'],
                ],
                'receive' => ['received_days_ago' => 5, 'chalan' => 'CH-ECL-8891', 'invoice' => 'INV-ECL-2201', 'accepted' => ['MAT-MEP-002' => '400.000']],
                'return' => ['return_qty' => '20.000', 'reason' => 'Insulation sheath pinched during coiling.', 'status' => 'approved'],
            ],
            // 6. Akij Formwork Plywood -> Received -> Return
            [
                'site' => $siteB, 'store' => $storeFrm, 'supplier' => $suppliers['SUP-AKIJ'] ?? null,
                'days_ago' => 8, 'remarks' => 'Formwork marine shuttering panels for podium deck.',
                'items' => [
                    ['code' => 'MAT-FRM-001', 'qty' => '120.000', 'cost' => '2200.0000', 'note' => '18mm film-faced ply.'],
                ],
                'receive' => ['received_days_ago' => 4, 'chalan' => 'CH-AKJ-3301', 'invoice' => 'INV-AKJ-7714', 'accepted' => ['MAT-FRM-001' => '120.000']],
                'return' => ['return_qty' => '4.000', 'reason' => 'Edge delamination on 4 sheets.', 'status' => 'pending'],
            ],
            // 7. Mirpur Ceramic Bricks -> Received -> Return
            [
                'site' => $siteRv, 'store' => $storeRv, 'supplier' => $suppliers['SUP-MIR'] ?? null,
                'days_ago' => 7, 'remarks' => 'First class machine-made clay bricks for perimeter masonry.',
                'items' => [
                    ['code' => 'MAT-MSN-001', 'qty' => '5000.000', 'cost' => '14.5000', 'note' => 'Standard auto gas bricks.'],
                ],
                'receive' => ['received_days_ago' => 3, 'chalan' => 'CH-MCW-9099', 'invoice' => 'INV-MCW-3312', 'accepted' => ['MAT-MSN-001' => '5000.000']],
                'return' => ['return_qty' => '150.000', 'reason' => 'Over-burnt and twisted bricks separated.', 'status' => 'pending'],
            ],
            // 8. Berger Paints -> Received -> Return
            [
                'site' => $siteA, 'store' => $storeMain, 'supplier' => $suppliers['SUP-BRG'] ?? null,
                'days_ago' => 6, 'remarks' => 'Bituminous damp proofing coating and exterior primer.',
                'items' => [
                    ['code' => 'MAT-PNT-001', 'qty' => '60.000', 'cost' => '380.0000', 'note' => 'Waterproof primer drums.'],
                ],
                'receive' => ['received_days_ago' => 2, 'chalan' => 'CH-BRG-1102', 'invoice' => 'INV-BRG-8821', 'accepted' => ['MAT-PNT-001' => '60.000']],
                'return' => ['return_qty' => '2.000', 'reason' => 'Damaged drum seal with minor leakage.', 'status' => 'draft'],
            ],
            // 9. Abul Khair Steel (AKS) -> Received -> Return
            [
                'site' => $siteA, 'store' => $storeMain, 'supplier' => $suppliers['SUP-AKS'] ?? null,
                'days_ago' => 5, 'remarks' => 'Stirrup tying wire and 10mm slab reinforcement mesh.',
                'items' => [
                    ['code' => 'MAT-STL-004', 'qty' => '300.000', 'cost' => '120.0000', 'note' => '20-gauge GI binding wire.'],
                ],
                'receive' => ['received_days_ago' => 2, 'chalan' => 'CH-AKS-9921', 'invoice' => 'INV-AKS-5501', 'accepted' => ['MAT-STL-004' => '300.000']],
                'return' => ['return_qty' => '10.000', 'reason' => 'Rust spots on outer coils.', 'status' => 'draft'],
            ],
            // 10. PPE Gear from Anwar Hardware -> Received
            [
                'site' => $siteA, 'store' => $storeMain, 'supplier' => $suppliers['SUP-ANWAR'] ?? null,
                'days_ago' => 4, 'remarks' => 'Personal protective equipment for civil crew night shift.',
                'items' => [
                    ['code' => 'MAT-PPE-001', 'qty' => '50.000', 'cost' => '450.0000', 'note' => 'EN397 Industrial Safety Helmets.'],
                ],
                'receive' => ['received_days_ago' => 1, 'chalan' => 'CH-ANW-2210', 'invoice' => 'INV-ANW-6601', 'accepted' => ['MAT-PPE-001' => '50.000']],
            ],
            // 11. Premier Cement -> Pending Stage 2 (Site Office Admin)
            [
                'site' => $siteB, 'store' => $storeFrm, 'supplier' => $suppliers['SUP-PREM'] ?? null,
                'days_ago' => 3, 'remarks' => 'Ordinary Portland Cement for high early strength column pours.',
                'items' => [
                    ['code' => 'MAT-CEM-002', 'qty' => '100.000', 'cost' => '570.0000', 'note' => '50kg OPC bags.'],
                ],
                'pending_stage' => 'office_admin',
            ],
            // 12. SSG Electrical -> Pending Stage 1 (Site Manager)
            [
                'site' => $siteA, 'store' => $storeMep, 'supplier' => $suppliers['SUP-SUPER'] ?? null,
                'days_ago' => 2, 'remarks' => 'Heavy duty junction boxes and cable trays for distribution ducts.',
                'items' => [
                    ['code' => 'MAT-MEP-001', 'qty' => '200.000', 'cost' => '45.0000', 'note' => 'PVC conduit fittings.'],
                ],
                'pending_stage' => 'site_manager',
            ],
            // 13. Walton HVAC -> Draft
            [
                'site' => $siteA, 'store' => $storeMep, 'supplier' => $suppliers['SUP-WALTON'] ?? null,
                'days_ago' => 1, 'remarks' => 'Draft estimate for basement exhaust fan and ducting package.',
                'items' => [
                    ['code' => 'MAT-MEP-002', 'qty' => '150.000', 'cost' => '88.0000', 'note' => 'Copper earthing cables.'],
                ],
                'is_draft' => true,
            ],
            // 14. Confidence Ready-Mix -> Draft
            [
                'site' => $siteRv, 'store' => $storeRv, 'supplier' => $suppliers['SUP-CONC'] ?? null,
                'days_ago' => 0, 'remarks' => 'Upcoming boundary wall mass concrete footing estimate.',
                'items' => [
                    ['code' => 'MAT-AGG-002', 'qty' => '40.000', 'cost' => '2800.0000', 'note' => '20mm crushed stone.'],
                ],
                'is_draft' => true,
            ],
        ];

        foreach ($reordersConfig as $cfg) {
            $site = $cfg['site'];
            $store = $cfg['store'];
            $supplier = $cfg['supplier'];

            $itemsPayload = [];
            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['code']] ?? null;
                if (! $mat) {
                    continue;
                }
                $itemsPayload[] = [
                    'material_id' => $mat->id,
                    'supplier_id' => $supplier?->id,
                    'requested_quantity' => $item['qty'],
                    'estimated_unit_cost' => $item['cost'],
                    'remarks' => $item['note'],
                ];
            }

            if (empty($itemsPayload)) {
                continue;
            }

            $req = $reorderService->create([
                'site_id' => $site->id,
                'store_id' => $store->id,
                'supplier_id' => $supplier?->id,
                'required_date' => now()->addDays(7)->toDateString(),
                'remarks' => $cfg['remarks'],
                'items' => $itemsPayload,
            ], $inventoryManager->id);

            if (! empty($cfg['is_draft'])) {
                continue;
            }

            $req = $reorderService->submitForAuthorization($req, $inventoryManager);
            $appReq = $req->approvalRequests()->latest('id')->first();

            if (! empty($cfg['pending_stage'])) {
                if ($cfg['pending_stage'] === 'office_admin' && $appReq) {
                    $appReq = $approvalService->approve($appReq, $siteManager, 'Site manager technical requirement approved.');
                    $reorderService->syncFromApprovalRequest($appReq, $siteManager->id);
                }
                continue;
            }

            // Full two-step approval
            if ($appReq) {
                $appReq = $approvalService->approve($appReq, $siteManager, 'Site technical review approved.');
                $appReq = $approvalService->approve($appReq, $siteOfficeAdmin, 'Financial budget allocation authorized.');
                $reorderService->syncFromApprovalRequest($appReq, $siteOfficeAdmin->id);
            }

            $req->refresh();

            // Goods Receipt (GRN)
            if (! empty($cfg['receive'])) {
                $recCfg = $cfg['receive'];
                $receiptItems = [];
                $reqItemsMap = $req->items->keyBy('material_id');

                foreach ($cfg['items'] as $item) {
                    $mat = $materials[$item['code']];
                    $rItem = $reqItemsMap->get($mat->id);
                    if (! $rItem) {
                        continue;
                    }

                    $acceptedQty = $recCfg['accepted'][$item['code']] ?? $item['qty'];
                    $rejectedQty = $recCfg['rejected'][$item['code']] ?? '0.000';

                    $receiptItems[] = [
                        'purchase_reorder_item_id' => $rItem->id,
                        'accepted_quantity' => $acceptedQty,
                        'rejected_quantity' => $rejectedQty,
                        'actual_unit_cost' => $item['cost'],
                        'remarks' => 'Inspected and accepted at yard weighbridge.',
                    ];
                }

                $receipt = $receiptService->receive([
                    'purchase_reorder_request_id' => $req->id,
                    'site_id' => $site->id,
                    'store_id' => $store->id,
                    'supplier_id' => $supplier?->id,
                    'received_date' => now()->subDays($recCfg['received_days_ago'] ?? 5)->toDateString(),
                    'supplier_reference' => $recCfg['chalan'],
                    'supplier_invoice_number' => $recCfg['invoice'],
                    'remarks' => 'Physical chalan countersigned. Quality and lab test tags attached.',
                    'items' => $receiptItems,
                ], $inventoryManager->id);

                // Purchase Return
                if (! empty($cfg['return'])) {
                    $retCfg = $cfg['return'];
                    $targetItem = $receipt->items->first();
                    if (! empty($retCfg['return_mat'])) {
                        $targetMat = $materials[$retCfg['return_mat']] ?? null;
                        if ($targetMat) {
                            $targetItem = $receipt->items->firstWhere('material_id', $targetMat->id) ?? $targetItem;
                        }
                    }

                    if ($targetItem) {
                        $returnRec = $returnService->create([
                            'purchase_receipt_id' => $receipt->id,
                            'remarks' => $retCfg['reason'],
                            'items' => [
                                [
                                    'purchase_receipt_item_id' => $targetItem->id,
                                    'quantity_returned' => $retCfg['return_qty'],
                                    'remarks' => $retCfg['reason'],
                                ],
                            ],
                        ], $inventoryManager->id);

                        if ($retCfg['status'] === 'approved') {
                            $returnService->submitForApproval($returnRec, $inventoryManager);
                            $returnService->approve($returnRec->fresh(), $siteManager);
                        } elseif ($retCfg['status'] === 'pending') {
                            $returnService->submitForApproval($returnRec, $inventoryManager);
                        }
                    }
                }
            }
        }

        $this->command?->info('✅ Purchasing (14 reorders, 10 receipts, 8 returns) seeded.');
    }
}
