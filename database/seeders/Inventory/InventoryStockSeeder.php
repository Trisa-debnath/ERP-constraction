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
        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first()
            ?? User::query()->first();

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

            $referenceId = abs(crc32($row['store_code'].'|'.$row['material_code'].'|opening_v2'));

            $exists = InventoryTransaction::query()
                ->where('store_id', $store->id)
                ->where('material_id', $material->id)
                ->where('transaction_type', 'opening_balance')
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
            // ---------------------------------------------------------
            // STR-MTA-MAIN (Metro Tower Main Material Yard)
            // ---------------------------------------------------------
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-CEM-001',
                'quantity' => '35.000', // Low stock! Reorder 50.000
                'unit_cost' => '540.0000',
                'reorder_level' => '50.000',
                'maximum_stock_level' => '400.000',
                'remarks' => 'Podium slab casting depleted cement lot. Needs replenishment.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-CEM-002',
                'quantity' => '120.000',
                'unit_cost' => '570.0000',
                'reorder_level' => '40.000',
                'maximum_stock_level' => '250.000',
                'remarks' => 'OPC reserved for core column casting.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-STL-001',
                'quantity' => '4800.000',
                'unit_cost' => '98.5000',
                'reorder_level' => '1500.000',
                'maximum_stock_level' => '10000.000',
                'remarks' => '16mm rebar stock in north staging rack.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-STL-002',
                'quantity' => '0.000', // Out of stock! Reorder 1200.000
                'unit_cost' => '99.0000',
                'reorder_level' => '1200.000',
                'maximum_stock_level' => '8000.000',
                'remarks' => '20mm rebar bundle fully utilized for retaining wall cages.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-STL-003',
                'quantity' => '2200.000',
                'unit_cost' => '100.5000',
                'reorder_level' => '800.000',
                'maximum_stock_level' => '5000.000',
                'remarks' => '10mm rebar for stirrups fabrication yard.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-STL-004',
                'quantity' => '280.000',
                'unit_cost' => '145.0000',
                'reorder_level' => '100.000',
                'maximum_stock_level' => '500.000',
                'remarks' => 'Binding wire rolls in dry storage bay.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-AGG-001',
                'quantity' => '65.000',
                'unit_cost' => '1850.0000',
                'reorder_level' => '20.000',
                'maximum_stock_level' => '120.000',
                'remarks' => 'Coarse sand bulk stock in aggregate bin #1.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-AGG-002',
                'quantity' => '85.000',
                'unit_cost' => '3600.0000',
                'reorder_level' => '30.000',
                'maximum_stock_level' => '160.000',
                'remarks' => 'Stone aggregate stock in bin #2.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-MSN-001',
                'quantity' => '12500.000',
                'unit_cost' => '14.5000',
                'reorder_level' => '3000.000',
                'maximum_stock_level' => '20000.000',
                'remarks' => 'First class brick stack near north perimeter.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-FRM-001',
                'quantity' => '140.000',
                'unit_cost' => '2200.0000',
                'reorder_level' => '40.000',
                'maximum_stock_level' => '250.000',
                'remarks' => 'Marine shuttering ply for podium slab formwork.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-FRM-003',
                'quantity' => '210.000',
                'unit_cost' => '1450.0000',
                'reorder_level' => '60.000',
                'maximum_stock_level' => '350.000',
                'remarks' => 'Steel acrow props stacked on pallets.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-PPE-001',
                'quantity' => '45.000',
                'unit_cost' => '350.0000',
                'reorder_level' => '25.000',
                'maximum_stock_level' => '120.000',
                'remarks' => 'Site safety helmets in safety officer cabinet.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-PPE-002',
                'quantity' => '8.000', // Low stock! Reorder 15.000
                'unit_cost' => '1650.0000',
                'reorder_level' => '15.000',
                'maximum_stock_level' => '80.000',
                'remarks' => 'Steel-toe safety boots in size 42-44.',
            ],
            [
                'store_code' => 'STR-MTA-MAIN',
                'material_code' => 'MAT-PNT-001',
                'quantity' => '12.000', // Low stock! Reorder 30.000
                'unit_cost' => '480.0000',
                'reorder_level' => '30.000',
                'maximum_stock_level' => '180.000',
                'remarks' => 'Exterior primer cans in chemical cage.',
            ],

            // ---------------------------------------------------------
            // STR-MTA-MEP (Metro Tower MEP Cage)
            // ---------------------------------------------------------
            [
                'store_code' => 'STR-MTA-MEP',
                'material_code' => 'MAT-MEP-001',
                'quantity' => '320.000',
                'unit_cost' => '45.0000',
                'reorder_level' => '120.000',
                'maximum_stock_level' => '800.000',
                'remarks' => 'Conduits for basement service installations.',
            ],
            [
                'store_code' => 'STR-MTA-MEP',
                'material_code' => 'MAT-MEP-002',
                'quantity' => '140.000', // Low stock! Reorder 200.000
                'unit_cost' => '88.0000',
                'reorder_level' => '200.000',
                'maximum_stock_level' => '1200.000',
                'remarks' => 'Copper cable coils in secure cage.',
            ],
            [
                'store_code' => 'STR-MTA-MEP',
                'material_code' => 'MAT-PLM-001',
                'quantity' => '110.000',
                'unit_cost' => '240.0000',
                'reorder_level' => '50.000',
                'maximum_stock_level' => '300.000',
                'remarks' => 'uPVC sanitary drainage pipes stacked horizontally.',
            ],
            [
                'store_code' => 'STR-MTA-MEP',
                'material_code' => 'MAT-PLM-002',
                'quantity' => '24.000', // Low stock! Reorder 40.000
                'unit_cost' => '175.0000',
                'reorder_level' => '40.000',
                'maximum_stock_level' => '250.000',
                'remarks' => 'PPR water supply pipe bundles.',
            ],

            // ---------------------------------------------------------
            // STR-MTB-FRM (Upper Structure Formwork Depot)
            // ---------------------------------------------------------
            [
                'store_code' => 'STR-MTB-FRM',
                'material_code' => 'MAT-FRM-001',
                'quantity' => '25.000', // Low stock! Reorder 40.000
                'unit_cost' => '2200.0000',
                'reorder_level' => '40.000',
                'maximum_stock_level' => '250.000',
                'remarks' => 'Advance formwork plywood for tower floors.',
            ],
            [
                'store_code' => 'STR-MTB-FRM',
                'material_code' => 'MAT-FRM-002',
                'quantity' => '450.000',
                'unit_cost' => '320.0000',
                'reorder_level' => '150.000',
                'maximum_stock_level' => '900.000',
                'remarks' => 'Scaffolding pipe bundle for external staging.',
            ],
            [
                'store_code' => 'STR-MTB-FRM',
                'material_code' => 'MAT-FRM-003',
                'quantity' => '42.000', // Low stock! Reorder 60.000
                'unit_cost' => '1450.0000',
                'reorder_level' => '60.000',
                'maximum_stock_level' => '350.000',
                'remarks' => 'Steel props for beam staging.',
            ],
            [
                'store_code' => 'STR-MTB-FRM',
                'material_code' => 'MAT-CEM-001',
                'quantity' => '20.000', // Low stock! Reorder 50.000
                'unit_cost' => '540.0000',
                'reorder_level' => '50.000',
                'maximum_stock_level' => '300.000',
                'remarks' => 'Depot cement stock for site setup.',
            ],
            [
                'store_code' => 'STR-MTB-FRM',
                'material_code' => 'MAT-STL-004',
                'quantity' => '35.000', // Low stock! Reorder 80.000
                'unit_cost' => '145.0000',
                'reorder_level' => '80.000',
                'maximum_stock_level' => '400.000',
                'remarks' => 'Binding wire stock at Sector 11 staging.',
            ],
            [
                'store_code' => 'STR-MTB-FRM',
                'material_code' => 'MAT-AGG-001',
                'quantity' => '12.000', // Low stock! Reorder 25.000
                'unit_cost' => '1850.0000',
                'reorder_level' => '25.000',
                'maximum_stock_level' => '100.000',
                'remarks' => 'Sand supply for leveling bed.',
            ],

            // ---------------------------------------------------------
            // STR-RVA-TEMP (River View Temporary Site Store)
            // ---------------------------------------------------------
            [
                'store_code' => 'STR-RVA-TEMP',
                'material_code' => 'MAT-CEM-001',
                'quantity' => '15.000', // Low stock! Reorder 40.000
                'unit_cost' => '540.0000',
                'reorder_level' => '40.000',
                'maximum_stock_level' => '200.000',
                'remarks' => 'Temporary security shed stock.',
            ],
            [
                'store_code' => 'STR-RVA-TEMP',
                'material_code' => 'MAT-MSN-001',
                'quantity' => '1500.000', // Low stock! Reorder 2000.000
                'unit_cost' => '14.5000',
                'reorder_level' => '2000.000',
                'maximum_stock_level' => '10000.000',
                'remarks' => 'Bricks for site boundary walling.',
            ],
            [
                'store_code' => 'STR-RVA-TEMP',
                'material_code' => 'MAT-FRM-002',
                'quantity' => '60.000', // Low stock! Reorder 100.000
                'unit_cost' => '320.0000',
                'reorder_level' => '100.000',
                'maximum_stock_level' => '400.000',
                'remarks' => 'Perimeter fence scaffold pipes.',
            ],
            [
                'store_code' => 'STR-RVA-TEMP',
                'material_code' => 'MAT-PPE-001',
                'quantity' => '8.000', // Low stock! Reorder 20.000
                'unit_cost' => '350.0000',
                'reorder_level' => '20.000',
                'maximum_stock_level' => '80.000',
                'remarks' => 'Guard helmets at River View site entrance.',
            ],

            // ---------------------------------------------------------
            // STR-GLS-YARD (Gulshan Main Site Yard)
            // ---------------------------------------------------------
            [
                'store_code' => 'STR-GLS-YARD',
                'material_code' => 'MAT-CEM-002',
                'quantity' => '200.000',
                'unit_cost' => '570.0000',
                'reorder_level' => '50.000',
                'maximum_stock_level' => '500.000',
                'remarks' => 'Initial cement delivery for Gulshan secant pile capping beam.',
            ],
            [
                'store_code' => 'STR-GLS-YARD',
                'material_code' => 'MAT-STL-001',
                'quantity' => '6000.000',
                'unit_cost' => '98.5000',
                'reorder_level' => '1500.000',
                'maximum_stock_level' => '12000.000',
                'remarks' => '16mm rebar stock for secant pile cages.',
            ],
            [
                'store_code' => 'STR-GLS-YARD',
                'material_code' => 'MAT-AGG-002',
                'quantity' => '120.000',
                'unit_cost' => '3600.0000',
                'reorder_level' => '30.000',
                'maximum_stock_level' => '250.000',
                'remarks' => 'Crushed stone aggregate for pile concrete.',
            ],

            // ---------------------------------------------------------
            // STR-EPZ-STL (EPZ Steel Structure Depot)
            // ---------------------------------------------------------
            [
                'store_code' => 'STR-EPZ-STL',
                'material_code' => 'MAT-STL-002',
                'quantity' => '3500.000',
                'unit_cost' => '99.0000',
                'reorder_level' => '1000.000',
                'maximum_stock_level' => '8000.000',
                'remarks' => '20mm rebar stock for warehouse foundation pedestals.',
            ],
            [
                'store_code' => 'STR-EPZ-STL',
                'material_code' => 'MAT-FRM-002',
                'quantity' => '600.000',
                'unit_cost' => '320.0000',
                'reorder_level' => '150.000',
                'maximum_stock_level' => '1200.000',
                'remarks' => 'Scaffolding staging pipes for PEB roof truss erection.',
            ],
            [
                'store_code' => 'STR-EPZ-STL',
                'material_code' => 'MAT-PPE-001',
                'quantity' => '60.000',
                'unit_cost' => '350.0000',
                'reorder_level' => '20.000',
                'maximum_stock_level' => '150.000',
                'remarks' => 'Safety hard hats for steel erection crew.',
            ],

            // ---------------------------------------------------------
            // STR-BRG-HEV (Bridge Heavy Marine Depot)
            // ---------------------------------------------------------
            [
                'store_code' => 'STR-BRG-HEV',
                'material_code' => 'MAT-CEM-002',
                'quantity' => '450.000',
                'unit_cost' => '570.0000',
                'reorder_level' => '100.000',
                'maximum_stock_level' => '1000.000',
                'remarks' => 'Sulphate resistant cement for river pier shafts.',
            ],
            [
                'store_code' => 'STR-BRG-HEV',
                'material_code' => 'MAT-STL-001',
                'quantity' => '12000.000',
                'unit_cost' => '98.5000',
                'reorder_level' => '3000.000',
                'maximum_stock_level' => '25000.000',
                'remarks' => '16mm heavy rebar coils for river pile cages.',
            ],
            [
                'store_code' => 'STR-BRG-HEV',
                'material_code' => 'MAT-AGG-001',
                'quantity' => '180.000',
                'unit_cost' => '1850.0000',
                'reorder_level' => '40.000',
                'maximum_stock_level' => '400.000',
                'remarks' => 'Sylhet sand for bridge pier concrete.',
            ],

            // ---------------------------------------------------------
            // STR-TCH-DAT (Data Center Equipment Yard)
            // ---------------------------------------------------------
            [
                'store_code' => 'STR-TCH-DAT',
                'material_code' => 'MAT-MEP-001',
                'quantity' => '500.000',
                'unit_cost' => '45.0000',
                'reorder_level' => '100.000',
                'maximum_stock_level' => '1500.000',
                'remarks' => 'Heavy duty PVC conduit for server room slab trenching.',
            ],
            [
                'store_code' => 'STR-TCH-DAT',
                'material_code' => 'MAT-MEP-002',
                'quantity' => '800.000',
                'unit_cost' => '88.0000',
                'reorder_level' => '200.000',
                'maximum_stock_level' => '2000.000',
                'remarks' => 'Flame retardant copper power cables.',
            ],
            [
                'store_code' => 'STR-TCH-DAT',
                'material_code' => 'MAT-PLM-002',
                'quantity' => '150.000',
                'unit_cost' => '175.0000',
                'reorder_level' => '30.000',
                'maximum_stock_level' => '400.000',
                'remarks' => 'PPR pipes for data center precision cooling condenser lines.',
            ],
        ];
    }
}
