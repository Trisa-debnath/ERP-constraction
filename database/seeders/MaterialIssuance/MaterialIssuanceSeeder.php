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

        $cement = Material::query()->where('material_code', 'MAT-CEM-001')->first();
        $rebar16 = Material::query()->where('material_code', 'MAT-STL-001')->first();
        $wire = Material::query()->where('material_code', 'MAT-STL-004')->first();
        $conduit = Material::query()->where('material_code', 'MAT-MEP-001')->first();
        $cable = Material::query()->where('material_code', 'MAT-MEP-002')->first();

        // -------------------------------------------------------------
        // 1. Issued Request + Material Return (Podium Column Reinforcement)
        // -------------------------------------------------------------
        if ($cement && $rebar16 && $wire) {
            $req1 = $service->create([
                'site_id' => $site->id,
                'store_id' => $store->id,
                'requested_for_employee_id' => $employee?->id,
                'receiver_name' => 'Engr. Mahmudul Islam',
                'purpose_of_use' => 'Basement B1 Grid C4-C9 column casting and reinforcement ties',
                'issue_date' => now()->subDays(4)->toDateString(),
                'remarks' => 'Pour scheduled for night shift.',
                'items' => [
                    [
                        'material_id' => $cement->id,
                        'quantity_requested' => '40.000',
                        'remarks' => 'Podium column concrete.',
                    ],
                    [
                        'material_id' => $rebar16->id,
                        'quantity_requested' => '1200.000',
                        'remarks' => 'Column main vertical bars.',
                    ],
                    [
                        'material_id' => $wire->id,
                        'quantity_requested' => '25.000',
                        'remarks' => 'Stirrup tying wire.',
                    ],
                ],
            ], $supervisor->id);

            // Submit
            $req1 = $service->submitForApproval($req1, $supervisor);
            $itemsMap1 = $req1->items->keyBy('material_id');

            // Step 1: Site Manager approves
            $req1 = $service->approveBySiteManager($req1, [
                'remarks' => 'Quantities verified against structural drawing SD-014.',
                'items' => [
                    ['material_issue_item_id' => $itemsMap1[$cement->id]->id, 'quantity_approved' => '40.000'],
                    ['material_issue_item_id' => $itemsMap1[$rebar16->id]->id, 'quantity_approved' => '1200.000'],
                    ['material_issue_item_id' => $itemsMap1[$wire->id]->id, 'quantity_approved' => '25.000'],
                ],
            ], $siteManager);

            // Step 2: Site Office Admin confirms
            $req1 = $service->confirmByOfficeAdmin($req1, [
                'remarks' => 'Stock availability confirmed in store.',
                'items' => [
                    ['material_issue_item_id' => $itemsMap1[$cement->id]->id, 'quantity_confirmed' => '40.000'],
                    ['material_issue_item_id' => $itemsMap1[$rebar16->id]->id, 'quantity_confirmed' => '1200.000'],
                    ['material_issue_item_id' => $itemsMap1[$wire->id]->id, 'quantity_confirmed' => '25.000'],
                ],
            ], $siteOfficeAdmin);

            // Storekeeper issues materials
            $req1 = $service->issue($req1, [
                'issue_date' => now()->subDays(4)->toDateString(),
                'receiver_name' => 'Engr. Mahmudul Islam',
                'receiver_employee_id' => $employee?->id,
                'remarks' => 'Dispatched from north gate store with physical chalan sign-off.',
                'items' => [
                    ['material_issue_item_id' => $itemsMap1[$cement->id]->id, 'quantity_issued' => '40.000', 'remarks' => '40 bags delivered to batching point.'],
                    ['material_issue_item_id' => $itemsMap1[$rebar16->id]->id, 'quantity_issued' => '1200.000', 'remarks' => 'Bundles weighed and cut.'],
                    ['material_issue_item_id' => $itemsMap1[$wire->id]->id, 'quantity_issued' => '25.000', 'remarks' => 'Delivered to bar benders.'],
                ],
            ], $inventoryManager, UploadedFile::fake()->create('receiver_signature.png', 20, 'image/png'));

            // Return unused materials (3 bags of cement and 2 kg wire unused after pour)
            $service->returnUnused($req1, [
                'return_date' => now()->subDays(3)->toDateString(),
                'remarks' => '3 unused cement bags and 2 kg wire returned intact to store.',
                'items' => [
                    [
                        'material_issue_item_id' => $itemsMap1[$cement->id]->id,
                        'quantity_returned' => '3.000',
                        'remarks' => 'Unopened bags returned to pallet.',
                    ],
                    [
                        'material_issue_item_id' => $itemsMap1[$wire->id]->id,
                        'quantity_returned' => '2.000',
                        'remarks' => 'Leftover roll returned.',
                    ],
                ],
            ], $inventoryManager);
        }

        // -------------------------------------------------------------
        // 2. Pending Site Manager Approval Request
        // -------------------------------------------------------------
        if ($mepStore && $conduit && $cable) {
            $req2 = $service->create([
                'site_id' => $site->id,
                'store_id' => $mepStore->id,
                'requested_for_employee_id' => $employee?->id,
                'receiver_name' => 'Md. Faruk (MEP Foreman)',
                'purpose_of_use' => 'Basement car parking lighting conduit and cable lay',
                'issue_date' => now()->toDateString(),
                'remarks' => 'Work starting tomorrow 8:00 AM.',
                'items' => [
                    [
                        'material_id' => $conduit->id,
                        'quantity_requested' => '80.000',
                        'remarks' => 'Rigid PVC conduits.',
                    ],
                    [
                        'material_id' => $cable->id,
                        'quantity_requested' => '150.000',
                        'remarks' => 'Lighting circuit supply.',
                    ],
                ],
            ], $supervisor->id);

            $service->submitForApproval($req2, $supervisor);
        }

        // -------------------------------------------------------------
        // 3. Pending Office Admin Confirmation Request
        // -------------------------------------------------------------
        if ($rebar16) {
            $req3 = $service->create([
                'site_id' => $site->id,
                'store_id' => $store->id,
                'requested_for_employee_id' => $employee?->id,
                'receiver_name' => 'Saiful Bari (Supervisor)',
                'purpose_of_use' => 'Ramp retaining wall horizontal shear rebar placement',
                'issue_date' => now()->addDay()->toDateString(),
                'remarks' => 'Urgent for ramp wall shuttering schedule.',
                'items' => [
                    [
                        'material_id' => $rebar16->id,
                        'quantity_requested' => '850.000',
                        'remarks' => 'Cut to 6m lengths.',
                    ],
                ],
            ], $supervisor->id);

            $req3 = $service->submitForApproval($req3, $supervisor);
            $itemsMap3 = $req3->items->keyBy('material_id');
            $service->approveBySiteManager($req3, [
                'remarks' => 'Approved as per ramp drawing section R-02.',
                'items' => [
                    ['material_issue_item_id' => $itemsMap3[$rebar16->id]->id, 'quantity_approved' => '850.000'],
                ],
            ], $siteManager);
        }

        // -------------------------------------------------------------
        // 4. Draft Request
        // -------------------------------------------------------------
        if ($cement) {
            $service->create([
                'site_id' => $site->id,
                'store_id' => $store->id,
                'requested_for_employee_id' => $employee?->id,
                'receiver_name' => 'Engr. Mahmudul Islam',
                'purpose_of_use' => 'Drainage channel benching and slope leveling',
                'issue_date' => now()->addDays(2)->toDateString(),
                'remarks' => 'Draft estimate for drainage contractor.',
                'items' => [
                    [
                        'material_id' => $cement->id,
                        'quantity_requested' => '20.000',
                        'remarks' => 'Mortar mix 1:3.',
                    ],
                ],
            ], $supervisor->id);
        }

        $this->command?->info('✅ Material issuance seed data created.');
    }
}
