<?php

namespace Database\Seeders\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMeterType;
use App\Enums\EquipmentMovementType;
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
        $storeA = SiteStore::query()->where('store_code', 'STR-MTA-MAIN')->first();
        $storeB = SiteStore::query()->where('store_code', 'STR-MTB-FRM')->first();

        $admin = User::query()->where('email', 'admin@capitalicon.test')->first() ?? User::query()->first();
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
                'remarks' => 'Boom cylinder hydraulic oil seal leaking. Maintenance in progress.',
                'status' => RecordStatus::Active->value,
            ],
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
                'remarks' => 'High-precision site setting out, grid alignment and verticality checks.',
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

        // Add additional meter readings for CAT Excavator and Dump Truck
        $excavator = $createdEquipment['EQ-EXC-001'] ?? null;
        if ($excavator) {
            $service->recordMeterReading($excavator, [
                'site_id' => $siteA->id,
                'reading_at' => now()->subDays(2),
                'hour_meter_reading' => 1435.00,
                'location_snapshot' => 'Basement Grid C4',
                'remarks' => 'End of shift reading after foundation trenching.',
            ], $admin->id);

            $service->recordMeterReading($excavator->fresh(), [
                'site_id' => $siteA->id,
                'reading_at' => now()->subDay(),
                'hour_meter_reading' => 1448.50,
                'location_snapshot' => 'North Gate Basement Excavation Pit',
                'remarks' => 'Daily inspection reading by plant supervisor.',
            ], $admin->id);
        }

        $truck = $createdEquipment['EQ-TRK-001'] ?? null;
        if ($truck) {
            $service->recordMeterReading($truck, [
                'site_id' => $siteA->id,
                'reading_at' => now()->subDays(2),
                'mileage_reading' => 34620.00,
                'location_snapshot' => 'Metro Tower Yard',
                'remarks' => 'Post-delivery odometer reading from Sylhet sand haul.',
            ], $admin->id);
        }

        // Create an Equipment Movement Request (Transfer Cummins Generator to Site B)
        $generator2 = $createdEquipment['EQ-GEN-002'] ?? null;
        if ($generator2 && $siteB) {
            $movementService = app(EquipmentMovementService::class);
            $approvalService = app(ApprovalRequestService::class);
            $moveApprovalService = app(EquipmentMovementApprovalService::class);

            $movement = $movementService->createDraft($generator2, [
                'scenario' => 'transfer',
                'source_site_id' => $siteA->id,
                'destination_site_id' => $siteB->id,
                'destination_store_id' => $storeB?->id,
                'movement_date' => now()->toDateString(),
                'movement_time' => '10:30',
                'mileage_reading' => 0,
                'hour_meter_reading' => $generator2->current_hour_meter,
                'machine_condition' => EquipmentCondition::Fair->value,
                'working_status' => EquipmentStatus::Available->value,
                'remarks' => 'Mobilizing 60kVA generator to upper structure site for temporary tower lighting.',
                'workflow_id' => ApprovalWorkflow::query()->where('code', 'EQUIP-MOVE-APR')->value('id'),
            ], $admin);

            $movement = $movementService->submitForApproval($movement, $admin);

            $appReq = $movement->approvalRequests()->latest('id')->first();
            if ($appReq) {
                $appReq = $approvalService->approve($appReq, $siteManager, 'Site manager verified generator requirement at Site B.');
                $moveApprovalService->syncFromApprovalRequest($appReq, $siteManager->id);
            }
        }

        $this->command?->info('✅ Equipment fleet and movements seeded.');
    }
}
