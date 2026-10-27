<?php

namespace Database\Seeders\Inventory;

use App\Enums\RecordStatus;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\Supplier;
use App\Models\UnitOfMeasure;
use Illuminate\Database\Seeder;

class InventoryCatalogSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->categoryData() as $category) {
            MaterialCategory::query()->updateOrCreate(
                ['code' => $category['code']],
                $category
            );
        }

        foreach ($this->unitData() as $unit) {
            UnitOfMeasure::query()->updateOrCreate(
                ['symbol' => $unit['symbol']],
                $unit
            );
        }

        $categories = MaterialCategory::query()->get()->keyBy('code');
        $units = UnitOfMeasure::query()->get()->keyBy('symbol');

        foreach ($this->materialData() as $material) {
            Material::query()->updateOrCreate(
                ['material_code' => $material['material_code']],
                [
                    'material_name' => $material['material_name'],
                    'category_id' => $categories[$material['category_code']]->id ?? null,
                    'unit_id' => $units[$material['unit_symbol']]->id,
                    'default_reorder_level' => $material['default_reorder_level'],
                    'maximum_stock_level' => $material['maximum_stock_level'],
                    'purchase_cost' => $material['purchase_cost'],
                    'description' => $material['description'],
                    'status' => RecordStatus::Active->value,
                ]
            );
        }

        foreach ($this->supplierData() as $supplier) {
            Supplier::query()->updateOrCreate(
                ['supplier_code' => $supplier['supplier_code']],
                $supplier
            );
        }
    }

    private function categoryData(): array
    {
        return [
            ['name' => 'Cement & Concrete', 'code' => 'CAT-CEM', 'description' => 'Cement, grout, and ready-mix support items.', 'status' => RecordStatus::Active->value],
            ['name' => 'Steel & Rebar', 'code' => 'CAT-STL', 'description' => 'Rebar, binding wire, and structural steel items.', 'status' => RecordStatus::Active->value],
            ['name' => 'Masonry', 'code' => 'CAT-MSN', 'description' => 'Brick, block, sand, and masonry support stock.', 'status' => RecordStatus::Active->value],
            ['name' => 'MEP Consumables', 'code' => 'CAT-MEP', 'description' => 'Electrical, plumbing, and low-voltage consumables.', 'status' => RecordStatus::Active->value],
        ];
    }

    private function unitData(): array
    {
        return [
            ['name' => 'Bag', 'symbol' => 'bag', 'precision_scale' => 3, 'status' => RecordStatus::Active->value],
            ['name' => 'Kilogram', 'symbol' => 'kg', 'precision_scale' => 3, 'status' => RecordStatus::Active->value],
            ['name' => 'Piece', 'symbol' => 'pc', 'precision_scale' => 3, 'status' => RecordStatus::Active->value],
            ['name' => 'Meter', 'symbol' => 'm', 'precision_scale' => 3, 'status' => RecordStatus::Active->value],
        ];
    }

    private function materialData(): array
    {
        return [
            [
                'material_code' => 'MAT-CEM-001',
                'material_name' => 'Portland Cement',
                'category_code' => 'CAT-CEM',
                'unit_symbol' => 'bag',
                'default_reorder_level' => '25.000',
                'maximum_stock_level' => '150.000',
                'purchase_cost' => '8.9000',
                'description' => 'General structural cement for slab, beam, and column casting.',
            ],
            [
                'material_code' => 'MAT-STL-001',
                'material_name' => '16mm Deformed Rebar',
                'category_code' => 'CAT-STL',
                'unit_symbol' => 'kg',
                'default_reorder_level' => '500.000',
                'maximum_stock_level' => '4000.000',
                'purchase_cost' => '0.9800',
                'description' => 'Primary reinforcement stock for structural works.',
            ],
            [
                'material_code' => 'MAT-MSN-001',
                'material_name' => '1st Class Brick',
                'category_code' => 'CAT-MSN',
                'unit_symbol' => 'pc',
                'default_reorder_level' => '3000.000',
                'maximum_stock_level' => '12000.000',
                'purchase_cost' => '0.1200',
                'description' => 'Facing and partition masonry brick stock.',
            ],
            [
                'material_code' => 'MAT-MEP-001',
                'material_name' => 'PVC Electrical Conduit',
                'category_code' => 'CAT-MEP',
                'unit_symbol' => 'm',
                'default_reorder_level' => '120.000',
                'maximum_stock_level' => '600.000',
                'purchase_cost' => '1.8500',
                'description' => 'Electrical conduit for basement and service routing.',
            ],
        ];
    }

    private function supplierData(): array
    {
        return [
            [
                'supplier_code' => 'SUP-CIC-001',
                'supplier_name' => 'Build Source Ltd',
                'contact_person' => 'Rakib Hasan',
                'phone' => '01715000001',
                'email' => 'sales@buildsource.test',
                'address' => 'Tejgaon Industrial Area, Dhaka',
                'tax_number' => 'TIN-BSL-2026-001',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-CIC-002',
                'supplier_name' => 'Rahman Steel Traders',
                'contact_person' => 'Mahbub Rahman',
                'phone' => '01715000002',
                'email' => 'commercial@rahmansteel.test',
                'address' => 'Narayanganj Steel Market, Dhaka',
                'tax_number' => 'TIN-RST-2026-002',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-CIC-003',
                'supplier_name' => 'Metro MEP Supplies',
                'contact_person' => 'Tasnia Sultana',
                'phone' => '01715000003',
                'email' => 'orders@metromep.test',
                'address' => 'Badda Link Road, Dhaka',
                'tax_number' => 'TIN-MMS-2026-003',
                'status' => RecordStatus::Active->value,
            ],
        ];
    }
}
