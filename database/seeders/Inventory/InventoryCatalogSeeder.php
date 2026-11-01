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

        foreach ($this->supplierData() as $supplier) {
            Supplier::query()->updateOrCreate(
                ['supplier_code' => $supplier['supplier_code']],
                $supplier
            );
        }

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
    }

    private function categoryData(): array
    {
        return [
            ['name' => 'Cement & Concrete', 'code' => 'CAT-CEM', 'description' => 'Structural cement, grout, and ready-mix concrete items.', 'status' => RecordStatus::Active->value],
            ['name' => 'Steel & Reinforcement', 'code' => 'CAT-STL', 'description' => 'Deformed rebar, binding wire, mesh, and structural steel.', 'status' => RecordStatus::Active->value],
            ['name' => 'Aggregates & Sand', 'code' => 'CAT-AGG', 'description' => 'Coarse sand, Sylhet sand, and crushed stone aggregate.', 'status' => RecordStatus::Active->value],
            ['name' => 'Masonry & Blocks', 'code' => 'CAT-MSN', 'description' => 'First class clay bricks, solid concrete blocks, and AAC blocks.', 'status' => RecordStatus::Active->value],
            ['name' => 'Timber & Formwork', 'code' => 'CAT-FRM', 'description' => 'Shuttering plywood, scaffolding pipes, props, and beam clamps.', 'status' => RecordStatus::Active->value],
            ['name' => 'MEP & Electrical', 'code' => 'CAT-MEP', 'description' => 'Electrical conduits, power cables, switches, and lighting gear.', 'status' => RecordStatus::Active->value],
            ['name' => 'Plumbing & Drainage', 'code' => 'CAT-PLM', 'description' => 'uPVC sanitary pipes, PPR pressure pipes, valves, and fittings.', 'status' => RecordStatus::Active->value],
            ['name' => 'Paints & Finishing', 'code' => 'CAT-PNT', 'description' => 'Primers, exterior weather-coat paint, putty, and waterproofing sealants.', 'status' => RecordStatus::Active->value],
            ['name' => 'Safety & PPE', 'code' => 'CAT-PPE', 'description' => 'Site helmets, safety harnesses, boots, gloves, and reflective vests.', 'status' => RecordStatus::Active->value],
        ];
    }

    private function unitData(): array
    {
        return [
            ['name' => 'Bag', 'symbol' => 'bag', 'precision_scale' => 3, 'status' => RecordStatus::Active->value],
            ['name' => 'Kilogram', 'symbol' => 'kg', 'precision_scale' => 3, 'status' => RecordStatus::Active->value],
            ['name' => 'Metric Ton', 'symbol' => 'ton', 'precision_scale' => 3, 'status' => RecordStatus::Active->value],
            ['name' => 'Piece', 'symbol' => 'pc', 'precision_scale' => 0, 'status' => RecordStatus::Active->value],
            ['name' => 'Meter', 'symbol' => 'm', 'precision_scale' => 2, 'status' => RecordStatus::Active->value],
            ['name' => 'Cubic Meter', 'symbol' => 'cu.m', 'precision_scale' => 3, 'status' => RecordStatus::Active->value],
            ['name' => 'Square Meter', 'symbol' => 'sq.m', 'precision_scale' => 2, 'status' => RecordStatus::Active->value],
            ['name' => 'Liter', 'symbol' => 'ltr', 'precision_scale' => 2, 'status' => RecordStatus::Active->value],
            ['name' => 'Pair', 'symbol' => 'pair', 'precision_scale' => 0, 'status' => RecordStatus::Active->value],
        ];
    }

    private function supplierData(): array
    {
        return [
            [
                'supplier_code' => 'SUP-BSRM',
                'supplier_name' => 'BSRM Steels Limited',
                'contact_person' => 'Md. Faruk Hossain',
                'phone' => '01715000001',
                'email' => 'corporate.sales@bsrm.test',
                'address' => 'Ali Mansion, 1207 Sadarghat Road, Chattogram & Tejgaon, Dhaka',
                'tax_number' => 'TIN-BSRM-1984-001',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-CROWN',
                'supplier_name' => 'Crown Cement PLC',
                'contact_person' => 'Kamal Uddin Ahmed',
                'phone' => '01715000002',
                'email' => 'sales@crowncement.test',
                'address' => 'Crown Chamber, Plot 58, Block E, Kemal Ataturk Avenue, Banani, Dhaka',
                'tax_number' => 'TIN-CRW-1994-002',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-BASH',
                'supplier_name' => 'Bashundhara Ready-Mix & Concrete',
                'contact_person' => 'Saiful Islam Khan',
                'phone' => '01715000003',
                'email' => 'readymix@bashundhara.test',
                'address' => 'Bashundhara Industrial Complex, Baridhara, Dhaka',
                'tax_number' => 'TIN-BASH-2005-003',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-RFL',
                'supplier_name' => 'RFL Plastic Pipes & Fittings',
                'contact_person' => 'Tanvir Ahmed',
                'phone' => '01715000004',
                'email' => 'pipesales@rflgroup.test',
                'address' => 'PRAN-RFL Centre, 105 Middle Badda, Dhaka',
                'tax_number' => 'TIN-RFL-2001-004',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-BRG',
                'supplier_name' => 'Berger Paints Bangladesh Ltd',
                'contact_person' => 'Nasrin Sultana',
                'phone' => '01715000005',
                'email' => 'projects@bergerbd.test',
                'address' => 'Berger House, House 8, Road 2, Sector 3, Uttara, Dhaka',
                'tax_number' => 'TIN-BRG-1970-005',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-MIR',
                'supplier_name' => 'Mirpur Ceramic Works Ltd',
                'contact_person' => 'Asaduzzaman Noor',
                'phone' => '01715000006',
                'email' => 'sales@mirpurceramic.test',
                'address' => 'Plot 11, Section 1, Mirpur, Dhaka',
                'tax_number' => 'TIN-MCW-1962-006',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-EAST',
                'supplier_name' => 'Eastern Cables Limited',
                'contact_person' => 'Mustafizur Rahman',
                'phone' => '01715000007',
                'email' => 'commercial@easterncables.test',
                'address' => 'Tejgaon Industrial Area, Dhaka',
                'tax_number' => 'TIN-ECL-1986-007',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-AKIJ',
                'supplier_name' => 'Akij Building Materials Ltd',
                'contact_person' => 'Mahbubul Alam',
                'phone' => '01715000008',
                'email' => 'orders@akijmaterials.test',
                'address' => 'Akij House, 198 Bir Uttam Mir Shawkat Sarak, Gulshan, Dhaka',
                'tax_number' => 'TIN-AKJ-2008-008',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-AKS',
                'supplier_name' => 'Abul Khair Steel Products Ltd (AKS)',
                'contact_person' => 'Enamul Haque',
                'phone' => '01715000009',
                'email' => 'corporate@aks.test',
                'address' => 'Navana Tower, Gulshan-1, Dhaka',
                'tax_number' => 'TIN-AKS-1993-009',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-PREM',
                'supplier_name' => 'Premier Cement Mills PLC',
                'contact_person' => 'Shafiqul Islam',
                'phone' => '01715000010',
                'email' => 'sales@premiercement.test',
                'address' => 'TK Bhaban, Kawran Bazar, Dhaka',
                'tax_number' => 'TIN-PRM-2001-010',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-CONC',
                'supplier_name' => 'Confidence Ready-Mix Concrete Ltd',
                'contact_person' => 'Zakir Hossain',
                'phone' => '01715000011',
                'email' => 'dispatch@confidencermc.test',
                'address' => 'Confidence Centre, Shahjadpur, Gulshan, Dhaka',
                'tax_number' => 'TIN-CNF-2006-011',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-BEX',
                'supplier_name' => 'Beximco Industrial Ceramics Ltd',
                'contact_person' => 'Farhan Chowdhury',
                'phone' => '01715000012',
                'email' => 'sales@beximcoceramics.test',
                'address' => 'Beximco Industrial Park, Sarabo, Kashimpur, Gazipur',
                'tax_number' => 'TIN-BEX-1997-012',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-SUPER',
                'supplier_name' => 'Super Star Electrical Products (SSG)',
                'contact_person' => 'Anwar Parvez',
                'phone' => '01715000013',
                'email' => 'info@superstargroup.test',
                'address' => 'Uday Tower, 57 Gulshan Avenue, Dhaka',
                'tax_number' => 'TIN-SSG-2004-013',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-WALTON',
                'supplier_name' => 'Walton Hi-Tech Industries (HVAC & Cables)',
                'contact_person' => 'Mizanur Rahman',
                'phone' => '01715000014',
                'email' => 'mep.sales@waltonbd.test',
                'address' => 'Chandra, Kaliakair, Gazipur',
                'tax_number' => 'TIN-WLT-2006-014',
                'status' => RecordStatus::Active->value,
            ],
            [
                'supplier_code' => 'SUP-ANWAR',
                'supplier_name' => 'Anwar Galvanizing & Hardware Ltd',
                'contact_person' => 'Tariqul Islam',
                'phone' => '01715000015',
                'email' => 'commercial@anwargroup.test',
                'address' => 'Baitul Hossain Building, 27 Dilkusha C/A, Dhaka',
                'tax_number' => 'TIN-ANW-1980-015',
                'status' => RecordStatus::Active->value,
            ],
        ];
    }

    private function materialData(): array
    {
        return [
            // Cement & Concrete
            [
                'material_code' => 'MAT-CEM-001',
                'material_name' => 'Portland Composite Cement (PCC 50kg)',
                'category_code' => 'CAT-CEM',
                'unit_symbol' => 'bag',
                'default_reorder_level' => '50.000',
                'maximum_stock_level' => '400.000',
                'purchase_cost' => '540.0000',
                'description' => 'General structural cement for beams, columns, slab casting and plaster works.',
            ],
            [
                'material_code' => 'MAT-CEM-002',
                'material_name' => 'Ordinary Portland Cement (OPC 50kg)',
                'category_code' => 'CAT-CEM',
                'unit_symbol' => 'bag',
                'default_reorder_level' => '40.000',
                'maximum_stock_level' => '250.000',
                'purchase_cost' => '570.0000',
                'description' => 'High-early-strength cement for critical deep foundation and high-rise core columns.',
            ],
            // Steel & Reinforcement
            [
                'material_code' => 'MAT-STL-001',
                'material_name' => '16mm 500W Deformed Rebar',
                'category_code' => 'CAT-STL',
                'unit_symbol' => 'kg',
                'default_reorder_level' => '1500.000',
                'maximum_stock_level' => '10000.000',
                'purchase_cost' => '98.5000',
                'description' => 'Main longitudinal reinforcement rebar for podium columns and heavy foundation rafts.',
            ],
            [
                'material_code' => 'MAT-STL-002',
                'material_name' => '20mm 500W Deformed Rebar',
                'category_code' => 'CAT-STL',
                'unit_symbol' => 'kg',
                'default_reorder_level' => '1200.000',
                'maximum_stock_level' => '8000.000',
                'purchase_cost' => '99.0000',
                'description' => 'Heavy structural reinforcement steel for basement retaining shear walls and grade beams.',
            ],
            [
                'material_code' => 'MAT-STL-003',
                'material_name' => '10mm 500W Deformed Rebar',
                'category_code' => 'CAT-STL',
                'unit_symbol' => 'kg',
                'default_reorder_level' => '800.000',
                'maximum_stock_level' => '5000.000',
                'purchase_cost' => '100.5000',
                'description' => 'Stirrup ties, distribution bars, and slab temperature reinforcement.',
            ],
            [
                'material_code' => 'MAT-STL-004',
                'material_name' => 'GI Binding Wire 20BWG',
                'category_code' => 'CAT-STL',
                'unit_symbol' => 'kg',
                'default_reorder_level' => '100.000',
                'maximum_stock_level' => '500.000',
                'purchase_cost' => '145.0000',
                'description' => 'Annealed galvanized binding wire for rebar tying and cage fabrication.',
            ],
            // Aggregates & Sand
            [
                'material_code' => 'MAT-AGG-001',
                'material_name' => 'Coarse Sylhet Sand (FM 2.5)',
                'category_code' => 'CAT-AGG',
                'unit_symbol' => 'cu.m',
                'default_reorder_level' => '20.000',
                'maximum_stock_level' => '120.000',
                'purchase_cost' => '1850.0000',
                'description' => 'Washed coarse river sand for structural concrete mixes.',
            ],
            [
                'material_code' => 'MAT-AGG-002',
                'material_name' => 'Crushed Stone Chips (3/4" Down)',
                'category_code' => 'CAT-AGG',
                'unit_symbol' => 'cu.m',
                'default_reorder_level' => '30.000',
                'maximum_stock_level' => '160.000',
                'purchase_cost' => '3600.0000',
                'description' => 'Hard black basalt crushed stone aggregate for structural slab and column casting.',
            ],
            // Masonry & Blocks
            [
                'material_code' => 'MAT-MSN-001',
                'material_name' => '1st Class Red Clay Brick',
                'category_code' => 'CAT-MSN',
                'unit_symbol' => 'pc',
                'default_reorder_level' => '3000.000',
                'maximum_stock_level' => '20000.000',
                'purchase_cost' => '14.5000',
                'description' => 'Standard burnt clay brick for exterior partition walls and boundary fencing.',
            ],
            [
                'material_code' => 'MAT-MSN-002',
                'material_name' => 'Solid Concrete Block (400x200x100mm)',
                'category_code' => 'CAT-MSN',
                'unit_symbol' => 'pc',
                'default_reorder_level' => '500.000',
                'maximum_stock_level' => '3500.000',
                'purchase_cost' => '55.0000',
                'description' => 'Load-bearing hollow/solid concrete block for basement perimeter divider walls.',
            ],
            // Timber & Formwork
            [
                'material_code' => 'MAT-FRM-001',
                'material_name' => 'Film-Faced Shuttering Plywood (18mm 8x4)',
                'category_code' => 'CAT-FRM',
                'unit_symbol' => 'pc',
                'default_reorder_level' => '40.000',
                'maximum_stock_level' => '250.000',
                'purchase_cost' => '2200.0000',
                'description' => 'Phenolic film coated marine plywood for fair-face concrete slab shuttering.',
            ],
            [
                'material_code' => 'MAT-FRM-002',
                'material_name' => 'Steel Scaffolding Pipe 48mm',
                'category_code' => 'CAT-FRM',
                'unit_symbol' => 'm',
                'default_reorder_level' => '150.000',
                'maximum_stock_level' => '900.000',
                'purchase_cost' => '320.0000',
                'description' => 'Heavy gauge galvanized steel staging pipes for perimeter scaffolding and tower support.',
            ],
            [
                'material_code' => 'MAT-FRM-003',
                'material_name' => 'Adjustable Steel Prop 3.5m',
                'category_code' => 'CAT-FRM',
                'unit_symbol' => 'pc',
                'default_reorder_level' => '60.000',
                'maximum_stock_level' => '350.000',
                'purchase_cost' => '1450.0000',
                'description' => 'Telescopic steel acrow props for slab beam support.',
            ],
            // MEP & Electrical
            [
                'material_code' => 'MAT-MEP-001',
                'material_name' => 'PVC Electrical Conduit Pipe 25mm',
                'category_code' => 'CAT-MEP',
                'unit_symbol' => 'm',
                'default_reorder_level' => '120.000',
                'maximum_stock_level' => '800.000',
                'purchase_cost' => '45.0000',
                'description' => 'Flame-retardant rigid PVC conduit for slab embedment and riser shafts.',
            ],
            [
                'material_code' => 'MAT-MEP-002',
                'material_name' => '2.5 sq mm Single Core FR Copper Cable',
                'category_code' => 'CAT-MEP',
                'unit_symbol' => 'm',
                'default_reorder_level' => '200.000',
                'maximum_stock_level' => '1200.000',
                'purchase_cost' => '88.0000',
                'description' => 'BDS certified copper building wire for site power distribution circuits.',
            ],
            // Plumbing & Drainage
            [
                'material_code' => 'MAT-PLM-001',
                'material_name' => 'uPVC Sanitary Pipe 110mm Class D',
                'category_code' => 'CAT-PLM',
                'unit_symbol' => 'm',
                'default_reorder_level' => '50.000',
                'maximum_stock_level' => '300.000',
                'purchase_cost' => '240.0000',
                'description' => 'Heavy soil and waste water piping for basement drainage stacks.',
            ],
            [
                'material_code' => 'MAT-PLM-002',
                'material_name' => 'PPR Water Supply Pipe 25mm',
                'category_code' => 'CAT-PLM',
                'unit_symbol' => 'm',
                'default_reorder_level' => '40.000',
                'maximum_stock_level' => '250.000',
                'purchase_cost' => '175.0000',
                'description' => 'Hot and cold water pressurized supply plumbing line.',
            ],
            // Paints & Finishing
            [
                'material_code' => 'MAT-PNT-001',
                'material_name' => 'Exterior Weather-Coat Primer',
                'category_code' => 'CAT-PNT',
                'unit_symbol' => 'ltr',
                'default_reorder_level' => '30.000',
                'maximum_stock_level' => '180.000',
                'purchase_cost' => '480.0000',
                'description' => 'Anti-fungal moisture resistant acrylic primer for external concrete surfaces.',
            ],
            // Safety & PPE
            [
                'material_code' => 'MAT-PPE-001',
                'material_name' => 'Industrial Safety Helmet (EN 397)',
                'category_code' => 'CAT-PPE',
                'unit_symbol' => 'pc',
                'default_reorder_level' => '25.000',
                'maximum_stock_level' => '120.000',
                'purchase_cost' => '350.0000',
                'description' => 'High-impact ABS construction hard hat with ratchet suspension.',
            ],
            [
                'material_code' => 'MAT-PPE-002',
                'material_name' => 'Steel-Toe Construction Safety Boots',
                'category_code' => 'CAT-PPE',
                'unit_symbol' => 'pair',
                'default_reorder_level' => '15.000',
                'maximum_stock_level' => '80.000',
                'purchase_cost' => '1650.0000',
                'description' => 'Steel toe cap and puncture resistant midsole safety boots for site workers.',
            ],
        ];
    }
}
