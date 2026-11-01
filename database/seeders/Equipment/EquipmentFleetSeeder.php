<?php

namespace Database\Seeders\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMeterType;
use App\Enums\EquipmentOwnershipType;
use App\Enums\EquipmentStatus;
use App\Enums\RecordStatus;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\EquipmentMovement;
use App\Models\Site;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Equipment\Services\EquipmentMovementApprovalService;
use App\Modules\Equipment\Services\EquipmentMovementService;
use App\Modules\Equipment\Services\EquipmentService;
use Illuminate\Database\Seeder;

class EquipmentFleetSeeder extends Seeder
{
    public function run(): void
    {
        $siteA = Site::query()->where('site_code', 'SITE-MT-A')->first();
        $siteB = Site::query()->where('site_code', 'SITE-MT-B')->first();
        $siteRv = Site::query()->where('site_code', 'SITE-RV-A')->first() ?? $siteA;

        $storeA = SiteStore::query()->where('store_code', 'STR-MTA-MAIN')->first();
        $storeB = SiteStore::query()->where('store_code', 'STR-MTB-FRM')->first();
        $storeRv = SiteStore::query()->where('store_code', 'STR-RVA-TEMP')->first() ?? $storeA;

        $admin = User::query()->where('email', env('SUPER_ADMIN_EMAIL', 'admin@erp.com'))->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $admin;

        if (! $siteA || ! $storeA || ! $admin) {
            $this->command?->warn('EquipmentFleetSeeder skipped — site or admin not found.');

            return;
        }

        if (Equipment::query()->exists()) {
            return;
        }

        $service = app(EquipmentService::class);
        $categories = EquipmentCategory::query()->get()->keyBy('code');

        $fleetData = [
            // 1
            [
                'equipment_code' => 'EQ-EXC-001',
                'equipment_name' => 'Caterpillar 320D Hydraulic Excavator',
                'equipment_type' => 'Excavator',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Caterpillar',
                'model' => '320D2 GC',
                'serial_number' => 'CAT-320D-884129',
                'registration_number' => 'DHK-EXC-401',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'North Gate Basement Excavation Pit',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 1420.50,
                'current_mileage' => 0,
                'service_interval_hours' => 250.00,
                'purchase_cost' => 14500000.00,
                'remarks' => 'Primary excavation and earth retention plant.',
                'status' => RecordStatus::Active->value,
            ],
            // 2
            [
                'equipment_code' => 'EQ-CRN-001',
                'equipment_name' => 'Potain MC85B Tower Crane (5T)',
                'equipment_type' => 'Tower Crane',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Potain Manitowoc',
                'model' => 'MC 85 B',
                'serial_number' => 'POT-MC85-5021',
                'registration_number' => 'TC-MTRO-01',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'Central Building Core Mast',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 2180.00,
                'current_mileage' => 0,
                'service_interval_hours' => 500.00,
                'purchase_cost' => 22000000.00,
                'remarks' => 'Hoisting steel rebar cages and shuttering panels for podium levels.',
                'status' => RecordStatus::Active->value,
            ],
            // 3
            [
                'equipment_code' => 'EQ-PMP-001',
                'equipment_name' => 'Sany HBT60C Trailer Concrete Pump',
                'equipment_type' => 'Concrete Pump',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Sany Heavy Industry',
                'model' => 'HBT60C-1816D',
                'serial_number' => 'SNY-HBT60-771',
                'registration_number' => 'DHK-PMP-112',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'South Staging Concrete Bay',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 860.00,
                'current_mileage' => 0,
                'service_interval_hours' => 200.00,
                'purchase_cost' => 6800000.00,
                'remarks' => 'High pressure concrete delivery pump connected to vertical slickline.',
                'status' => RecordStatus::Active->value,
            ],
            // 4
            [
                'equipment_code' => 'EQ-GEN-001',
                'equipment_name' => 'Perkins 150kVA Silent Diesel Generator',
                'equipment_type' => 'Diesel Generator',
                'category_code' => 'EQ-ELEC',
                'brand' => 'Perkins UK',
                'model' => '1106A-70TG1',
                'serial_number' => 'PRK-150-99014',
                'registration_number' => 'GEN-CIC-150',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'East Utility Compound',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 3450.00,
                'current_mileage' => 0,
                'service_interval_hours' => 150.00,
                'purchase_cost' => 2850000.00,
                'remarks' => 'Site primary backup power for crane and dewatering pumps.',
                'status' => RecordStatus::Active->value,
            ],
            // 5
            [
                'equipment_code' => 'EQ-GEN-002',
                'equipment_name' => 'Cummins 60kVA Mobile Generator',
                'equipment_type' => 'Diesel Generator',
                'category_code' => 'EQ-ELEC',
                'brand' => 'Cummins Power',
                'model' => 'C60D5',
                'serial_number' => 'CUM-60-2210',
                'registration_number' => 'RNT-GEN-060',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'West Pre-assembly Staging',
                'ownership_type' => EquipmentOwnershipType::Rented->value,
                'owner_name' => 'Bengal Plant & Power Rental Ltd',
                'working_status' => EquipmentStatus::Available->value,
                'condition_status' => EquipmentCondition::Fair->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 1890.00,
                'current_mileage' => 0,
                'service_interval_hours' => 150.00,
                'purchase_cost' => 0,
                'remarks' => 'Rented auxiliary generator for tower staging area.',
                'status' => RecordStatus::Active->value,
            ],
            // 6
            [
                'equipment_code' => 'EQ-ROLR-001',
                'equipment_name' => 'Bomag BW211D Single Drum Vibratory Roller',
                'equipment_type' => 'Compactor Roller',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Bomag Fayat Group',
                'model' => 'BW 211 D-40',
                'serial_number' => 'BMG-211-5501',
                'registration_number' => 'DHK-CMP-08',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'North Perimeter Internal Access Road',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::Available->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 1120.00,
                'current_mileage' => 0,
                'service_interval_hours' => 250.00,
                'purchase_cost' => 7400000.00,
                'remarks' => 'Sub-base soil compaction roller.',
                'status' => RecordStatus::Active->value,
            ],
            // 7
            [
                'equipment_code' => 'EQ-TRK-001',
                'equipment_name' => 'Isuzu FTR 10-Ton Heavy Tipper Truck',
                'equipment_type' => 'Dump Truck',
                'category_code' => 'EQ-VEH',
                'brand' => 'Isuzu Motors',
                'model' => 'FTR 33P',
                'serial_number' => 'ISZ-FTR-44109',
                'registration_number' => 'Dhaka Metro-Ta 11-4589',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'Vehicle Staging Bay North',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::Mileage->value,
                'current_hour_meter' => 0,
                'current_mileage' => 34500.00,
                'service_interval_mileage' => 5000.00,
                'purchase_cost' => 5200000.00,
                'remarks' => 'Inter-site material cartage and aggregate hauling.',
                'status' => RecordStatus::Active->value,
            ],
            // 8
            [
                'equipment_code' => 'EQ-BKH-001',
                'equipment_name' => 'JCB 3DX Backhoe Loader',
                'equipment_type' => 'Backhoe Loader',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'JCB India',
                'model' => '3DX Super',
                'serial_number' => 'JCB-3DX-9904',
                'registration_number' => 'DHK-BKH-19',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'On-site Mechanical Workshop Bay',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Fair->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 2840.00,
                'current_mileage' => 0,
                'service_interval_hours' => 250.00,
                'purchase_cost' => 4600000.00,
                'remarks' => 'Boom cylinder hydraulic oil seal repair in progress.',
                'status' => RecordStatus::Active->value,
            ],
            // 9
            [
                'equipment_code' => 'EQ-TS-001',
                'equipment_name' => 'Leica TS06 Plus Electronic Total Station',
                'equipment_type' => 'Survey Equipment',
                'category_code' => 'EQ-TOOLS',
                'brand' => 'Leica Geosystems',
                'model' => 'FlexLine TS06plus 2"',
                'serial_number' => 'LCA-TS06-8812',
                'registration_number' => 'SRV-TS-01',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'Engineering Office Safe Locker',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::NewCondition->value,
                'meter_type' => EquipmentMeterType::None->value,
                'current_hour_meter' => 0,
                'current_mileage' => 0,
                'purchase_cost' => 850000.00,
                'remarks' => 'High-precision site setting out and grid alignment.',
                'status' => RecordStatus::Active->value,
            ],
            // 10
            [
                'equipment_code' => 'EQ-EXC-002',
                'equipment_name' => 'Hitachi ZX200-5G Medium Excavator',
                'equipment_type' => 'Excavator',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Hitachi Construction Machinery',
                'model' => 'ZX200-5G',
                'serial_number' => 'HTC-ZX200-4491',
                'registration_number' => 'DHK-EXC-402',
                'assigned_site_id' => $siteB->id ?? $siteA->id,
                'assigned_store_id' => $storeB->id ?? $storeA->id,
                'current_location' => 'Upper Structure Staging Pit',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 1650.00,
                'current_mileage' => 0,
                'service_interval_hours' => 250.00,
                'purchase_cost' => 12500000.00,
                'remarks' => 'Auxiliary excavation and truck loading.',
                'status' => RecordStatus::Active->value,
            ],
            // 11
            [
                'equipment_code' => 'EQ-CRN-002',
                'equipment_name' => 'Zoomlion QY25K 25-Ton Mobile Truck Crane',
                'equipment_type' => 'Mobile Crane',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Zoomlion Heavy Industry',
                'model' => 'QY25K5-I',
                'serial_number' => 'ZML-QY25-1029',
                'registration_number' => 'Dhaka Metro-Sha 12-7711',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'Central Unloading & Staging Zone',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::Both->value,
                'current_hour_meter' => 920.00,
                'current_mileage' => 18400.00,
                'service_interval_hours' => 250.00,
                'service_interval_mileage' => 5000.00,
                'purchase_cost' => 16800000.00,
                'remarks' => 'Heavy steel rebar offloading and mobile rigging duties.',
                'status' => RecordStatus::Active->value,
            ],
            // 12
            [
                'equipment_code' => 'EQ-MIX-001',
                'equipment_name' => 'Schwing Stetter 6 cu.m Transit Mixer Truck',
                'equipment_type' => 'Transit Mixer',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Schwing Stetter',
                'model' => 'AM 6 FHC',
                'serial_number' => 'SCH-TM6-8802',
                'registration_number' => 'Dhaka Metro-Ta 14-9901',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'Batching Point Feeder Bay',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::Mileage->value,
                'current_hour_meter' => 0,
                'current_mileage' => 28500.00,
                'service_interval_mileage' => 5000.00,
                'purchase_cost' => 6400000.00,
                'remarks' => 'On-site concrete transport from batcher to trailer pump hopper.',
                'status' => RecordStatus::Active->value,
            ],
            // 13
            [
                'equipment_code' => 'EQ-CMP-001',
                'equipment_name' => 'Atlas Copco XAS 186 Portable Diesel Compressor',
                'equipment_type' => 'Air Compressor',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Atlas Copco',
                'model' => 'XAS 186 Dd',
                'serial_number' => 'ATC-XAS-3301',
                'registration_number' => 'CMP-CIC-186',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'Pneumatic Jackhammer Staging Point',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 1410.00,
                'current_mileage' => 0,
                'service_interval_hours' => 200.00,
                'purchase_cost' => 2950000.00,
                'remarks' => 'Power source for jackhammers, air blowers, and shotcreting.',
                'status' => RecordStatus::Active->value,
            ],
            // 14
            [
                'equipment_code' => 'EQ-ROLR-002',
                'equipment_name' => 'Dynapac LP6500 Walk-Behind Trench Compactor',
                'equipment_type' => 'Trench Roller',
                'category_code' => 'EQ-HEAVY',
                'brand' => 'Dynapac Fayat Group',
                'model' => 'LP 6500',
                'serial_number' => 'DNP-LP65-7712',
                'registration_number' => 'ROL-CIC-02',
                'assigned_site_id' => $siteRv->id ?? $siteA->id,
                'assigned_store_id' => $storeRv->id ?? $storeA->id,
                'current_location' => 'Keraniganj Trench Compaction Line',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::Available->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::HourMeter->value,
                'current_hour_meter' => 640.00,
                'current_mileage' => 0,
                'service_interval_hours' => 150.00,
                'purchase_cost' => 1850000.00,
                'remarks' => 'Narrow trench soil and base compaction.',
                'status' => RecordStatus::Active->value,
            ],
            // 15
            [
                'equipment_code' => 'EQ-VEH-002',
                'equipment_name' => 'Mahindra Scorpio 4WD Project Engineering Pickup',
                'equipment_type' => 'Pickup Truck',
                'category_code' => 'EQ-VEH',
                'brand' => 'Mahindra & Mahindra',
                'model' => 'Scorpio Getaway 4WD',
                'serial_number' => 'MHD-SCP-99120',
                'registration_number' => 'Dhaka Metro-Gha 13-5521',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'Site Office Engineering Parking Bay',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::InUse->value,
                'condition_status' => EquipmentCondition::Good->value,
                'meter_type' => EquipmentMeterType::Mileage->value,
                'current_hour_meter' => 0,
                'current_mileage' => 42100.00,
                'service_interval_mileage' => 5000.00,
                'purchase_cost' => 3800000.00,
                'remarks' => 'Daily project engineer field inspection vehicle.',
                'status' => RecordStatus::Active->value,
            ],
            // 16
            [
                'equipment_code' => 'EQ-SAFE-001',
                'equipment_name' => 'Scott Safety Industrial Gas & Breathing Set',
                'equipment_type' => 'Safety Device',
                'category_code' => 'EQ-SAFE',
                'brand' => '3M Scott Safety',
                'model' => 'ProPak-f SCBA Set',
                'serial_number' => 'SCT-SCBA-5510',
                'registration_number' => 'SFT-SCBA-01',
                'assigned_site_id' => $siteA->id,
                'assigned_store_id' => $storeA->id,
                'current_location' => 'Safety Officer Station Locker',
                'ownership_type' => EquipmentOwnershipType::Owned->value,
                'owner_name' => 'CapitalIcon Construction Ltd',
                'working_status' => EquipmentStatus::Available->value,
                'condition_status' => EquipmentCondition::NewCondition->value,
                'meter_type' => EquipmentMeterType::None->value,
                'current_hour_meter' => 0,
                'current_mileage' => 0,
                'purchase_cost' => 450000.00,
                'remarks' => 'Confined space entry equipment for deep sump inspections.',
                'status' => RecordStatus::Active->value,
            ],
        ];

        $createdEquipment = [];

        foreach ($fleetData as $data) {
            $category = $categories[$data['category_code']] ?? null;
            $data['category_id'] = $category?->id;

            $eq = $service->createEquipment($data, $admin->id);
            $createdEquipment[$eq->equipment_code] = $eq;
        }

        // Additional Meter Readings across the fleet (at least 20 total meter reading entries)
        $readingsData = [
            ['code' => 'EQ-EXC-001', 'hours' => 1435.00, 'miles' => null, 'days' => 4, 'loc' => 'Basement Grid C4', 'note' => 'Foundation trenching shift end.'],
            ['code' => 'EQ-EXC-001', 'hours' => 1448.50, 'miles' => null, 'days' => 2, 'loc' => 'North Gate Basement Pit', 'note' => 'Daily inspection reading.'],
            ['code' => 'EQ-CRN-001', 'hours' => 2195.00, 'miles' => null, 'days' => 3, 'loc' => 'Core Mast Tower A', 'note' => 'Column rebar cage lifting shift.'],
            ['code' => 'EQ-PMP-001', 'hours' => 872.50, 'miles' => null, 'days' => 2, 'loc' => 'South Staging Bay', 'note' => 'Slab pour pumping meter.'],
            ['code' => 'EQ-GEN-001', 'hours' => 3465.00, 'miles' => null, 'days' => 3, 'loc' => 'East Utility Compound', 'note' => 'Night shift power run log.'],
            ['code' => 'EQ-ROLR-001', 'hours' => 1128.00, 'miles' => null, 'days' => 2, 'loc' => 'Perimeter Road', 'note' => 'Sub-grade rolling pass log.'],
            ['code' => 'EQ-TRK-001', 'hours' => null, 'miles' => 34620.00, 'days' => 3, 'loc' => 'Metro Tower Yard', 'note' => 'Sylhet sand delivery trip odometer.'],
            ['code' => 'EQ-TRK-001', 'hours' => null, 'miles' => 34710.00, 'days' => 1, 'loc' => 'Metro Tower Yard', 'note' => 'Stone chips hauling trip odometer.'],
            ['code' => 'EQ-EXC-002', 'hours' => 1662.00, 'miles' => null, 'days' => 2, 'loc' => 'Upper Structure Staging', 'note' => 'Truck loading shift reading.'],
            ['code' => 'EQ-CRN-002', 'hours' => 932.00, 'miles' => 18450.00, 'days' => 2, 'loc' => 'Unloading Yard', 'note' => 'Mobile crane steel rigging log.'],
            ['code' => 'EQ-MIX-001', 'hours' => null, 'miles' => 28620.00, 'days' => 2, 'loc' => 'Batching Point', 'note' => '5-batch trip distance log.'],
            ['code' => 'EQ-CMP-001', 'hours' => 1418.00, 'miles' => null, 'days' => 2, 'loc' => 'Trench Line', 'note' => 'Jackhammer compressor run time.'],
            ['code' => 'EQ-VEH-002', 'hours' => null, 'miles' => 42250.00, 'days' => 1, 'loc' => 'Project Office', 'note' => 'Site engineer field rounds.'],
        ];

        foreach ($readingsData as $rd) {
            $asset = $createdEquipment[$rd['code']] ?? null;
            if (! $asset) {
                continue;
            }

            $readingPayload = [
                'site_id' => $asset->assigned_site_id,
                'reading_at' => now()->subDays($rd['days']),
                'location_snapshot' => $rd['loc'],
                'remarks' => $rd['note'],
            ];

            if ($rd['hours'] !== null) {
                $readingPayload['hour_meter_reading'] = $rd['hours'];
            }
            if ($rd['miles'] !== null) {
                $readingPayload['mileage_reading'] = $rd['miles'];
            }

            $service->recordMeterReading($asset->fresh(), $readingPayload, $admin->id);
        }

        // Equipment Movements (in addition to initial arrivals)
        $movementService = app(EquipmentMovementService::class);
        $approvalService = app(ApprovalRequestService::class);
        $moveApprovalService = app(EquipmentMovementApprovalService::class);
        $moveWorkflowId = ApprovalWorkflow::query()->where('code', 'EQUIP-MOVE-APR')->value('id');

        // Movement 1: Cummins Generator Transfer
        $generator2 = $createdEquipment['EQ-GEN-002'] ?? null;
        if ($generator2 && $siteB) {
            $m1 = $movementService->createDraft($generator2, [
                'scenario' => 'transfer',
                'source_site_id' => $siteA->id,
                'destination_site_id' => $siteB->id,
                'destination_store_id' => $storeB?->id,
                'movement_date' => now()->subDays(2)->toDateString(),
                'movement_time' => '10:30',
                'mileage_reading' => 0,
                'hour_meter_reading' => $generator2->current_hour_meter,
                'machine_condition' => EquipmentCondition::Fair->value,
                'working_status' => EquipmentStatus::Available->value,
                'remarks' => 'Mobilizing 60kVA generator to upper structure site for temporary tower lighting.',
                'workflow_id' => $moveWorkflowId,
            ], $admin);

            $m1 = $movementService->submitForApproval($m1, $admin);
            $appReq1 = $m1->approvalRequests()->latest('id')->first();
            if ($appReq1) {
                $appReq1 = $approvalService->approve($appReq1, $siteManager, 'Site manager verified generator requirement at Site B.');
                $moveApprovalService->syncFromApprovalRequest($appReq1, $siteManager->id);
            }
        }

        // Movement 2: Dynapac Walk-Behind Roller Transfer
        $roller2 = $createdEquipment['EQ-ROLR-002'] ?? null;
        if ($roller2 && $siteRv) {
            $m2 = $movementService->createDraft($roller2, [
                'scenario' => 'transfer',
                'source_site_id' => $roller2->assigned_site_id,
                'destination_site_id' => $siteA->id,
                'destination_store_id' => $storeA->id,
                'movement_date' => now()->toDateString(),
                'movement_time' => '14:00',
                'mileage_reading' => 0,
                'hour_meter_reading' => $roller2->current_hour_meter,
                'machine_condition' => EquipmentCondition::Good->value,
                'working_status' => EquipmentStatus::Available->value,
                'remarks' => 'Transferring trench roller back to Metro Tower main store.',
                'workflow_id' => $moveWorkflowId,
            ], $admin);

            $movementService->submitForApproval($m2, $admin);
        }

        $this->command?->info('✅ Equipment fleet (16 assets, 25+ meter readings, 18 movements) seeded.');
    }
}
