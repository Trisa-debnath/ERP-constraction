<?php

namespace Database\Seeders\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMaintenanceStatus;
use App\Enums\EquipmentMaintenanceTriggerType;
use App\Enums\EquipmentStatus;
use App\Models\ApprovalRequest;
use App\Models\Equipment;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\Site;
use App\Models\Supplier;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Equipment\Services\EquipmentMaintenanceApprovalService;
use App\Modules\Equipment\Services\EquipmentMaintenancePlanService;
use App\Modules\Equipment\Services\EquipmentMaintenanceRecordService;
use App\Modules\Equipment\Services\EquipmentMaintenanceReminderService;
use Illuminate\Database\Seeder;

class EquipmentMaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@capitalicon.test')->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $admin;

        $excavator = Equipment::query()->where('equipment_code', 'EQ-EXC-001')->first();
        $generator = Equipment::query()->where('equipment_code', 'EQ-GEN-001')->first();
        $truck = Equipment::query()->where('equipment_code', 'EQ-TRK-001')->first();
        $backhoe = Equipment::query()->where('equipment_code', 'EQ-BKH-001')->first();

        if (! $excavator || ! $generator || ! $admin) {
            $this->command?->warn('EquipmentMaintenanceSeeder skipped — equipment or admin not found.');

            return;
        }

        if (EquipmentMaintenanceRecord::query()->exists()) {
            return;
        }

        $planService = app(EquipmentMaintenancePlanService::class);
        $recordService = app(EquipmentMaintenanceRecordService::class);
        $reminderService = app(EquipmentMaintenanceReminderService::class);
        $approvalService = app(ApprovalRequestService::class);
        $maintApprovalService = app(EquipmentMaintenanceApprovalService::class);

        // -------------------------------------------------------------
        // 1. Preventive Maintenance Plans
        // -------------------------------------------------------------
        $excavatorPlan = $planService->create($excavator, [
            'plan_name' => 'CAT 320D 250-Hour Engine Lube & Filter Service',
            'maintenance_type' => 'preventive',
            'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
            'interval_hours' => 250.00,
            'lead_hours' => 25,
            'last_service_hour_meter' => 1200.00,
            'description' => 'Replace engine oil, lube filter, primary & secondary fuel filters, grease all bucket pins.',
            'is_active' => true,
        ], $admin->id);
        $reminderService->syncForPlan($excavatorPlan);

        $genPlan = $planService->create($generator, [
            'plan_name' => 'Perkins 150kVA 150-Hour Lube & Air Filter Service',
            'maintenance_type' => 'preventive',
            'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
            'interval_hours' => 150.00,
            'lead_hours' => 15,
            'last_service_hour_meter' => 3350.00,
            'description' => 'Drain engine oil, replace oil filter, clean radiator fins, check belt tension.',
            'is_active' => true,
        ], $admin->id);
        $reminderService->syncForPlan($genPlan);

        if ($truck) {
            $truckPlan = $planService->create($truck, [
                'plan_name' => 'Isuzu Dump Truck 5,000 km Periodic Inspection',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::Mileage->value,
                'interval_mileage' => 5000.00,
                'lead_mileage' => 250,
                'last_service_mileage' => 30000.00,
                'description' => 'Change engine oil, lube chassis, inspect brake pads and pneumatic air lines.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($truckPlan);
        }

        // -------------------------------------------------------------
        // 2. Completed Maintenance Record: CAT 320D Excavator 250h Service
        // -------------------------------------------------------------
        $rec1 = $recordService->createDraft($excavator, [
            'maintenance_plan_id' => $excavatorPlan->id,
            'maintenance_type' => 'preventive',
            'service_date' => now()->subDays(12)->toDateString(),
            'current_hour_meter' => $excavator->current_hour_meter,
            'maintenance_description' => 'Scheduled 250-hour routine servicing completed by BanglaCAT service engineers.',
            'technician_vendor_name' => 'Bangla Trac (BanglaCAT) Service Division',
            'remarks' => 'Machine serviced and returned to operational site status with full load test.',
            'cost_items' => [
                ['cost_category' => 'parts', 'item_name' => 'Mobil Delvac 15W-40 Engine Oil (28 Liters)', 'quantity' => 28, 'unit_cost' => 420.00, 'notes' => 'Caterpillar spec'],
                ['cost_category' => 'parts', 'item_name' => 'CAT 1R-1808 Engine Oil Filter', 'quantity' => 1, 'unit_cost' => 3500.00, 'notes' => 'Genuine OEM filter'],
                ['cost_category' => 'parts', 'item_name' => 'CAT 1R-0751 Secondary Fuel Filter', 'quantity' => 1, 'unit_cost' => 4200.00, 'notes' => 'Genuine OEM filter'],
                ['cost_category' => 'labor', 'item_name' => 'BanglaCAT Mobile Technician Service Callout', 'quantity' => 1, 'unit_cost' => 8500.00, 'notes' => 'Field labor 4 hours'],
            ],
        ], $admin);

        // Submit for approval -> Approve -> Start -> Complete
        $rec1 = $recordService->submitForApproval($rec1, $admin);
        $appReq1 = $rec1->approvalRequests()->latest('id')->first();
        if ($appReq1) {
            $appReq1 = $approvalService->approve($appReq1, $siteManager, 'Verified 250h service completion requirement.');
            $appReq1 = $approvalService->approve($appReq1, $siteOfficeAdmin, 'Approved service invoice.');
            $maintApprovalService->syncFromApprovalRequest($appReq1, $siteOfficeAdmin->id);
        }

        $rec1->refresh();
        $rec1 = $recordService->start($rec1, [
            'started_at' => now()->subDays(12)->setTime(8, 30),
            'current_hour_meter' => $excavator->current_hour_meter,
            'remarks' => 'BanglaCAT service team on site.',
        ], $admin);

        $rec1 = $recordService->complete($rec1, [
            'completed_at' => now()->subDays(12)->setTime(14, 0),
            'service_date' => now()->subDays(12)->toDateString(),
            'current_hour_meter' => $excavator->current_hour_meter,
            'remarks' => 'Oil pressure and filter integrity tested. Engine purring smoothly.',
        ], $admin);

        // -------------------------------------------------------------
        // 3. In-Progress Maintenance Record: JCB 3DX Backhoe Loader
        // -------------------------------------------------------------
        if ($backhoe) {
            // First set status to available so createDraft passes validation, then start sets it back
            $backhoe->update(['working_status' => EquipmentStatus::Available->value]);

            $rec2 = $recordService->createDraft($backhoe, [
                'maintenance_type' => 'corrective',
                'service_date' => now()->subDay()->toDateString(),
                'current_hour_meter' => 2840.00,
                'maintenance_description' => 'Boom main lift cylinder hydraulic oil gland seal replacement and line bleeding.',
                'technician_vendor_name' => 'M/S Uttara Hydraulic & Engineering Works',
                'remarks' => 'Cylinder piston dismantled for seal replacement.',
                'cost_items' => [
                    ['cost_category' => 'parts', 'item_name' => 'JCB Hydraulic Cylinder Seal Kit', 'quantity' => 1, 'unit_cost' => 6500.00, 'notes' => 'Imported OEM kit'],
                    ['cost_category' => 'parts', 'item_name' => 'ISO VG 68 Hydraulic Oil (40 Liters)', 'quantity' => 40, 'unit_cost' => 380.00, 'notes' => 'Top-up fluid'],
                    ['cost_category' => 'labor', 'item_name' => 'Hydraulic Fitter Specialist Charge', 'quantity' => 1, 'unit_cost' => 5000.00, 'notes' => 'Bench overhaul'],
                ],
            ], $admin);

            $rec2 = $recordService->submitForApproval($rec2, $admin);
            $appReq2 = $rec2->approvalRequests()->latest('id')->first();
            if ($appReq2) {
                $appReq2 = $approvalService->approve($appReq2, $siteManager, 'Approved urgent hydraulic repair to avoid downtime.');
                $appReq2 = $approvalService->approve($appReq2, $siteOfficeAdmin, 'Budget approved.');
                $maintApprovalService->syncFromApprovalRequest($appReq2, $siteOfficeAdmin->id);
            }

            $rec2->refresh();
            $recordService->start($rec2, [
                'started_at' => now()->subDay()->setTime(9, 0),
                'current_hour_meter' => 2840.00,
                'remarks' => 'Cylinder removed and taken to workshop bench.',
            ], $admin);
        }

        // -------------------------------------------------------------
        // 4. Scheduled Upcoming Maintenance: Perkins 150kVA Generator
        // -------------------------------------------------------------
        $rec3 = $recordService->createDraft($generator, [
            'maintenance_plan_id' => $genPlan->id,
            'maintenance_type' => 'preventive',
            'service_date' => now()->addDays(3)->toDateString(),
            'current_hour_meter' => 3450.00,
            'maintenance_description' => '150-hour scheduled service due at 3,500 hours. Pre-ordering filters and engine oil.',
            'technician_vendor_name' => 'CapitalIcon In-House Plant Technician (Faruk)',
            'remarks' => 'Service scheduled for Sunday morning off-peak window.',
            'cost_items' => [
                ['cost_category' => 'parts', 'item_name' => '15W-40 Diesel Engine Oil (18 Liters)', 'quantity' => 18, 'unit_cost' => 400.00, 'notes' => 'In-house stock'],
                ['cost_category' => 'parts', 'item_name' => 'Perkins 2654403 Oil Filter', 'quantity' => 1, 'unit_cost' => 2800.00, 'notes' => 'In-house stock'],
            ],
        ], $admin);

        $this->command?->info('✅ Equipment maintenance plans and records seeded.');
    }
}
