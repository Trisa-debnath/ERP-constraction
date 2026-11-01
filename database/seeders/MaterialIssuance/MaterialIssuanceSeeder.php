<?php

namespace Database\Seeders\MaterialIssuance;

use App\Models\Employee;
use App\Models\Material;
use App\Models\MaterialIssueRequest;
use App\Models\Site;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\MaterialIssuance\Services\MaterialIssuanceService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

class MaterialIssuanceSeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first();
        $store = SiteStore::query()->where('store_code', 'STR-MTA-MAIN')->first();
        $mepStore = SiteStore::query()->where('store_code', 'STR-MTA-MEP')->first();

        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $inventoryManager;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $inventoryManager;
        $supervisor = User::query()->where('email', 'salma.begum@capitalicon.test')->first() ?? $inventoryManager;

        $employee = Employee::query()->where('user_id', $siteManager->id)->first() ?? Employee::query()->first();

        if (! $site || ! $store || ! $inventoryManager) {
            $this->command?->warn('MaterialIssuanceSeeder skipped — site, store, or users not found.');

            return;
        }

        if (MaterialIssueRequest::query()->exists()) {
            return;
        }

        $service = app(MaterialIssuanceService::class);
        $materials = Material::query()->get()->keyBy('material_code');

        $requestsConfig = [
            // 1. Column Casting (Cement, Rebar, Wire) -> Issued -> Return
            [
                'store' => $store,
                'receiver' => 'Engr. Mahmudul Islam',
                'purpose' => 'Basement B1 Grid C4-C9 column casting and reinforcement ties',
                'days_ago' => 12,
                'remarks' => 'Pour scheduled for night shift.',
                'items' => [
                    ['code' => 'MAT-CEM-001', 'qty' => '25.000', 'note' => 'Podium column concrete.'],
                    ['code' => 'MAT-STL-001', 'qty' => '400.000', 'note' => 'Column main vertical bars.'],
                    ['code' => 'MAT-STL-004', 'qty' => '10.000', 'note' => 'Stirrup tying wire.'],
                ],
                'status' => 'issued',
                'return' => [
                    ['code' => 'MAT-CEM-001', 'return_qty' => '2.000', 'note' => 'Unopened bags returned to pallet.'],
                    ['code' => 'MAT-STL-004', 'return_qty' => '1.000', 'note' => 'Leftover roll returned.'],
                ],
            ],
            // 2. Drainage trench benching (Cement & Sand) -> Issued -> Return
            [
                'store' => $store,
                'receiver' => 'Saiful Bari (Supervisor)',
                'purpose' => 'Basement storm water drainage trench base and slope benching',
                'days_ago' => 11,
                'remarks' => 'Mortar mix 1:3 work.',
                'items' => [
                    ['code' => 'MAT-CEM-001', 'qty' => '15.000', 'note' => 'Drainage mortar.'],
                    ['code' => 'MAT-AGG-001', 'qty' => '3.000', 'note' => 'Plaster sand.'],
                ],
                'status' => 'issued',
                'return' => [
                    ['code' => 'MAT-CEM-001', 'return_qty' => '1.000', 'note' => '1 intact bag returned.'],
                ],
            ],
            // 3. Shuttering staging (Props & Plywood) -> Issued -> Return
            [
                'store' => $store,
                'receiver' => 'Abdul Jalil (Master Carpenter)',
                'purpose' => 'Ground floor beam shuttering and falsework staging',
                'days_ago' => 10,
                'remarks' => 'Heavy staging props and plywood panels.',
                'items' => [
                    ['code' => 'MAT-FRM-001', 'qty' => '20.000', 'note' => '18mm marine plywood.'],
                    ['code' => 'MAT-FRM-003', 'qty' => '30.000', 'note' => 'Heavy acrow props.'],
                ],
                'status' => 'issued',
                'return' => [
                    ['code' => 'MAT-FRM-001', 'return_qty' => '2.000', 'note' => 'Uncut sheets returned.'],
                ],
            ],
            // 4. Electrical conduits (PVC Conduits) -> Issued -> Return
            [
                'store' => $mepStore,
                'receiver' => 'Md. Faruk (MEP Foreman)',
                'purpose' => 'Basement B1 ceiling lighting conduit run and distribution boxes',
                'days_ago' => 9,
                'remarks' => 'PVC conduits for slab cast embedment.',
                'items' => [
                    ['code' => 'MAT-MEP-001', 'qty' => '50.000', 'note' => '25mm rigid PVC conduits.'],
                ],
                'status' => 'issued',
                'return' => [
                    ['code' => 'MAT-MEP-001', 'return_qty' => '4.000', 'note' => 'Excess uncut lengths returned.'],
                ],
            ],
            // 5. Electrical cables (Cables) -> Issued -> Return
            [
                'store' => $mepStore,
                'receiver' => 'Sohag Ali (Electrician)',
                'purpose' => 'Basement car parking temporary illumination wiring',
                'days_ago' => 8,
                'remarks' => 'Lighting circuit lines.',
                'items' => [
                    ['code' => 'MAT-MEP-002', 'qty' => '80.000', 'note' => '2.5mm red & black cables.'],
                ],
                'status' => 'issued',
                'return' => [
                    ['code' => 'MAT-MEP-002', 'return_qty' => '5.000', 'note' => 'Coil offcut returned.'],
                ],
            ],
            // 6. Plumbing pipes (uPVC Pipes) -> Issued -> Return
            [
                'store' => $mepStore,
                'receiver' => 'Jamil Ahmed (Plumber)',
                'purpose' => 'Basement wastewater sump drainage riser sleeve pipes',
                'days_ago' => 7,
                'remarks' => 'Sanitary pipe installation.',
                'items' => [
                    ['code' => 'MAT-PLM-001', 'qty' => '12.000', 'note' => '110mm uPVC drainage pipes.'],
                ],
                'status' => 'issued',
                'return' => [
                    ['code' => 'MAT-PLM-001', 'return_qty' => '1.000', 'note' => 'Full length pipe returned.'],
                ],
            ],
            // 7. Brick masonry (Bricks & Cement) -> Issued -> Return
            [
                'store' => $store,
                'receiver' => 'Md. Faruk Hossain (Head Mason)',
                'purpose' => 'Substation perimeter blast wall brickwork',
                'days_ago' => 6,
                'remarks' => '5-inch brick masonry work.',
                'items' => [
                    ['code' => 'MAT-MSN-001', 'qty' => '800.000', 'note' => 'Clay bricks.'],
                    ['code' => 'MAT-CEM-001', 'qty' => '10.000', 'note' => 'Mortar cement.'],
                ],
                'status' => 'issued',
                'return' => [
                    ['code' => 'MAT-MSN-001', 'return_qty' => '25.000', 'note' => 'Surplus bricks stacked back.'],
                ],
            ],
            // 8. PPE Gear (Helmets) -> Issued -> Return
            [
                'store' => $store,
                'receiver' => 'Mominul Islam (Steel Fixer Lead)',
                'purpose' => 'Safety gear distribution for new reinforcement fabrication team',
                'days_ago' => 5,
                'remarks' => 'Helmets and safety vests.',
                'items' => [
                    ['code' => 'MAT-PPE-001', 'qty' => '15.000', 'note' => 'White site safety helmets.'],
                ],
                'status' => 'issued',
                'return' => [
                    ['code' => 'MAT-PPE-001', 'return_qty' => '2.000', 'note' => 'Two extra helmets returned to store.'],
                ],
            ],
            // 9. Rebar for shear wall (Rebar) -> Issued
            [
                'store' => $store,
                'receiver' => 'Rashidul Hasan (Bar Bender)',
                'purpose' => 'Lift core shear wall starter bars and stirrup ties',
                'days_ago' => 4,
                'remarks' => 'BBS section SW-02.',
                'items' => [
                    ['code' => 'MAT-STL-001', 'qty' => '350.000', 'note' => '16mm rebar.'],
                    ['code' => 'MAT-STL-004', 'qty' => '8.000', 'note' => 'Binding wire.'],
                ],
                'status' => 'issued',
            ],
            // 10. Water supply pipes (PPR Pipes) -> Issued
            [
                'store' => $mepStore,
                'receiver' => 'Jamil Ahmed (Plumber)',
                'purpose' => 'Temporary construction water manifold header pipes',
                'days_ago' => 3,
                'remarks' => 'Curing water distribution lines.',
                'items' => [
                    ['code' => 'MAT-PLM-002', 'qty' => '15.000', 'note' => '32mm PPR pipes.'],
                ],
                'status' => 'issued',
            ],
            // 11. Pending Office Admin Confirmation (Ramp Wall Rebar)
            [
                'store' => $store,
                'receiver' => 'Saiful Bari (Supervisor)',
                'purpose' => 'Basement vehicular ramp retaining wall vertical bars',
                'days_ago' => 2,
                'remarks' => 'Approved by site manager, awaiting office admin stock confirmation.',
                'items' => [
                    ['code' => 'MAT-STL-001', 'qty' => '300.000', 'note' => 'Cut to 6m lengths.'],
                ],
                'status' => 'pending_office_admin',
            ],
            // 12. Pending Office Admin Confirmation (Waterproofing Primer)
            [
                'store' => $store,
                'receiver' => 'Engr. Mahmudul Islam',
                'purpose' => 'Basement retaining wall external primer coat',
                'days_ago' => 2,
                'remarks' => 'Awaiting office admin confirmation.',
                'items' => [
                    ['code' => 'MAT-PNT-001', 'qty' => '10.000', 'note' => 'Damp proofing primer.'],
                ],
                'status' => 'pending_office_admin',
            ],
            // 13. Pending Site Manager Approval (Electrical Conduit)
            [
                'store' => $mepStore,
                'receiver' => 'Md. Faruk (MEP Foreman)',
                'purpose' => 'Ground floor retail units electrical conduits',
                'days_ago' => 1,
                'remarks' => 'Submitted by supervisor, awaiting site manager review.',
                'items' => [
                    ['code' => 'MAT-MEP-001', 'qty' => '60.000', 'note' => 'PVC conduits.'],
                ],
                'status' => 'pending_site_manager',
            ],
            // 14. Draft Request
            [
                'store' => $store,
                'receiver' => 'Engr. Mahmudul Islam',
                'purpose' => 'Advance draft estimate for podium edge parapet shuttering',
                'days_ago' => 0,
                'remarks' => 'Draft requisition for next week.',
                'items' => [
                    ['code' => 'MAT-FRM-001', 'qty' => '15.000', 'note' => '18mm ply.'],
                ],
                'status' => 'draft',
            ],
        ];

        foreach ($requestsConfig as $cfg) {
            $store = $cfg['store'];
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

            $req = $service->create([
                'site_id' => $store->site_id,
                'store_id' => $store->id,
                'requested_for_employee_id' => $employee?->id,
                'receiver_name' => $cfg['receiver'],
                'purpose_of_use' => $cfg['purpose'],
                'issue_date' => now()->subDays($cfg['days_ago'])->toDateString(),
                'remarks' => $cfg['remarks'],
                'items' => $itemsPayload,
            ], $supervisor->id);

            if ($cfg['status'] === 'draft') {
                continue;
            }

            // Submit
            $req = $service->submitForApproval($req, $supervisor);
            $itemsMap = $req->items->keyBy('material_id');

            if ($cfg['status'] === 'pending_site_manager') {
                continue;
            }

            // Step 1: Site Manager approves
            $approveItems = [];
            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['code']];
                $rItem = $itemsMap[$mat->id];
                $approveItems[] = ['material_issue_item_id' => $rItem->id, 'quantity_approved' => $item['qty']];
            }

            $req = $service->approveBySiteManager($req, [
                'remarks' => 'Quantities verified against structural drawing schedule.',
                'items' => $approveItems,
            ], $siteManager);

            if ($cfg['status'] === 'pending_office_admin') {
                continue;
            }

            // Step 2: Site Office Admin confirms
            $confirmItems = [];
            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['code']];
                $rItem = $itemsMap[$mat->id];
                $confirmItems[] = ['material_issue_item_id' => $rItem->id, 'quantity_confirmed' => $item['qty']];
            }

            $req = $service->confirmByOfficeAdmin($req, [
                'remarks' => 'Stock availability confirmed in store.',
                'items' => $confirmItems,
            ], $siteOfficeAdmin);

            // Step 3: Physical Issue with signature
            $issueItems = [];
            foreach ($cfg['items'] as $item) {
                $mat = $materials[$item['code']];
                $rItem = $itemsMap[$mat->id];
                $issueItems[] = [
                    'material_issue_item_id' => $rItem->id,
                    'quantity_issued' => $item['qty'],
                    'remarks' => 'Delivered to worksite team with physical chalan sign-off.',
                ];
            }

            $req = $service->issue($req, [
                'issue_date' => now()->subDays($cfg['days_ago'])->toDateString(),
                'receiver_name' => $cfg['receiver'],
                'receiver_employee_id' => $employee?->id,
                'remarks' => 'Dispatched from site store.',
                'items' => $issueItems,
            ], $inventoryManager, UploadedFile::fake()->create('receiver_signature.png', 20, 'image/png'));

            // Step 4: Unused Material Return
            if (! empty($cfg['return'])) {
                $returnItems = [];
                $reqItemsMap = $req->items->keyBy('material_id');

                foreach ($cfg['return'] as $retItem) {
                    $mat = $materials[$retItem['code']] ?? null;
                    if (! $mat || ! isset($reqItemsMap[$mat->id])) {
                        continue;
                    }
                    $returnItems[] = [
                        'material_issue_item_id' => $reqItemsMap[$mat->id]->id,
                        'quantity_returned' => $retItem['return_qty'],
                        'remarks' => $retItem['note'],
                    ];
                }

                if (! empty($returnItems)) {
                    $service->returnUnused($req, [
                        'return_date' => now()->subDays(max(0, $cfg['days_ago'] - 1))->toDateString(),
                        'remarks' => 'Surplus unused materials returned intact to store.',
                        'items' => $returnItems,
                    ], $inventoryManager);
                }
            }
        }

        $this->command?->info('✅ Material issuance (14 requests, 10 receipts, 8 returns) seeded.');
    }
}
