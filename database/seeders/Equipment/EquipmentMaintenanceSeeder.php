<?php

namespace Database\Seeders\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMaintenanceStatus;
use App\Enums\EquipmentMaintenanceTriggerType;
use App\Enums\EquipmentStatus;
use App\Models\ApprovalRequest;
use App\Models\Equipment;
use App\Models\EquipmentMaintenancePlan;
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
        $admin = User::query()->where('email', env('SUPER_ADMIN_EMAIL', 'admin@erp.com'))->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $admin;

        if (EquipmentMaintenanceRecord::query()->exists()) {
            return;
        }

        $planService = app(EquipmentMaintenancePlanService::class);
        $recordService = app(EquipmentMaintenanceRecordService::class);
        $reminderService = app(EquipmentMaintenanceReminderService::class);
        $approvalService = app(ApprovalRequestService::class);
        $maintApprovalService = app(EquipmentMaintenanceApprovalService::class);

        $assets = Equipment::query()->get()->keyBy('equipment_code');

        // -------------------------------------------------------------
        // 1. Preventive Maintenance Plans (8 Plans)
        // -------------------------------------------------------------
        $plans = [];

        // Plan 1: CAT 320D Excavator
        if (isset($assets['EQ-EXC-001'])) {
            $p = $planService->create($assets['EQ-EXC-001'], [
                'plan_name' => 'CAT 320D 250-Hour Engine Lube & Filter Service',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 250.00,
                'lead_hours' => 25,
                'last_service_hour_meter' => 1200.00,
                'description' => 'Replace engine oil, lube filter, primary & secondary fuel filters, grease all bucket pins.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['CAT_250'] = $p;
        }

        // Plan 2: Perkins 150kVA Generator
        if (isset($assets['EQ-GEN-001'])) {
            $p = $planService->create($assets['EQ-GEN-001'], [
                'plan_name' => 'Perkins 150kVA 150-Hour Lube & Air Filter Service',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 150.00,
                'lead_hours' => 15,
                'last_service_hour_meter' => 3350.00,
                'description' => 'Drain engine oil, replace oil filter, clean radiator fins, check belt tension.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['PRK_150'] = $p;
        }

        // Plan 3: Isuzu Tipper Truck
        if (isset($assets['EQ-TRK-001'])) {
            $p = $planService->create($assets['EQ-TRK-001'], [
                'plan_name' => 'Isuzu Dump Truck 5,000 km Periodic Inspection',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::Mileage->value,
                'interval_mileage' => 5000.00,
                'lead_mileage' => 250,
                'last_service_mileage' => 30000.00,
                'description' => 'Change engine oil, lube chassis, inspect brake pads and pneumatic air lines.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['ISZ_5K'] = $p;
        }

        // Plan 4: Sany Concrete Pump
        if (isset($assets['EQ-PMP-001'])) {
            $p = $planService->create($assets['EQ-PMP-001'], [
                'plan_name' => 'Sany HBT60 200-Hour Hydraulic & S-Valve Overhaul',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 200.00,
                'lead_hours' => 20,
                'last_service_hour_meter' => 700.00,
                'description' => 'Spectacle wear plate inspection, cutting ring clearance check, hydraulic return filter swap.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['SNY_200'] = $p;
        }

        // Plan 5: Bomag Roller
        if (isset($assets['EQ-ROLR-001'])) {
            $p = $planService->create($assets['EQ-ROLR-001'], [
                'plan_name' => 'Bomag BW211 250-Hour Drum Vibration & Engine Service',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 250.00,
                'lead_hours' => 25,
                'last_service_hour_meter' => 900.00,
                'description' => 'Vibratory exciter oil check, rubber buffer mountings check, engine oil change.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['BMG_250'] = $p;
        }

        // Plan 6: Hitachi ZX200 Excavator
        if (isset($assets['EQ-EXC-002'])) {
            $p = $planService->create($assets['EQ-EXC-002'], [
                'plan_name' => 'Hitachi ZX200 250-Hour Lube & Pilot Filter Swap',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 250.00,
                'lead_hours' => 25,
                'last_service_hour_meter' => 1500.00,
                'description' => 'Track tension grease fill, engine filter replacement, hydraulic pilot filter service.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['HTC_250'] = $p;
        }

        // Plan 7: Schwing Stetter Mixer Truck
        if (isset($assets['EQ-MIX-001'])) {
            $p = $planService->create($assets['EQ-MIX-001'], [
                'plan_name' => 'Transit Mixer 5,000 km Drum Gearbox & Lube Service',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::Mileage->value,
                'interval_mileage' => 5000.00,
                'lead_mileage' => 250,
                'last_service_mileage' => 25000.00,
                'description' => 'Drum planetary gearbox oil change, water pump seal inspection, chassis lubrication.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['MIX_5K'] = $p;
        }

        // Plan 8: Atlas Copco Compressor
        if (isset($assets['EQ-CMP-001'])) {
            $p = $planService->create($assets['EQ-CMP-001'], [
                'plan_name' => 'Atlas Copco XAS 200-Hour Compressor Oil & Air Filter',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 200.00,
                'lead_hours' => 20,
                'last_service_hour_meter' => 1300.00,
                'description' => 'Compressor screw element oil, air intake filter swap, minimum pressure valve check.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['CMP_200'] = $p;
        }

        // Plan 9: Zoomlion Tower Crane
        if (isset($assets['EQ-TOWR-001'])) {
            $p = $planService->create($assets['EQ-TOWR-001'], [
                'plan_name' => 'Zoomlion Tower Crane 250-Hour Slewing Ring & Hoist Brake Check',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 250.00,
                'lead_hours' => 25,
                'last_service_hour_meter' => 1100.00,
                'description' => 'EP2 lithium grease slewing ring gear teeth, test hoist overload limiter, check wire rope lay.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['TOWR_250'] = $p;
        }

        // Plan 10: Zoomlion 25T Mobile Crane
        if (isset($assets['EQ-CRN-001'])) {
            $p = $planService->create($assets['EQ-CRN-001'], [
                'plan_name' => 'Zoomlion 25T Mobile Crane 5,000 km Chassis & Boom Telescoping Inspection',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::Mileage->value,
                'interval_mileage' => 5000.00,
                'lead_mileage' => 250,
                'last_service_mileage' => 15000.00,
                'description' => 'Telescopic boom slider wear check, outrigger hydraulic cylinder leak check, chassis service.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['CRN_5K'] = $p;
        }

        // Plan 11: Dynapac Trench Roller
        if (isset($assets['EQ-ROL-002'])) {
            $p = $planService->create($assets['EQ-ROL-002'], [
                'plan_name' => 'Dynapac D.Matt 150-Hour Remote Control & Drum Drive Service',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 150.00,
                'lead_hours' => 15,
                'last_service_hour_meter' => 380.00,
                'description' => 'Drum eccentric drive oil change, hydraulic hose inspection, infrared sensor test.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['ROL2_150'] = $p;
        }

        // Plan 12: Cummins 80kVA Silent Generator
        if (isset($assets['EQ-GEN-002'])) {
            $p = $planService->create($assets['EQ-GEN-002'], [
                'plan_name' => 'Cummins 80kVA 200-Hour Oil & Fuel Water Separator Service',
                'maintenance_type' => 'preventive',
                'trigger_type' => EquipmentMaintenanceTriggerType::HourMeter->value,
                'interval_hours' => 200.00,
                'lead_hours' => 20,
                'last_service_hour_meter' => 850.00,
                'description' => 'Drain water separator, 15W-40 lube oil change, test auto mains failure (AMF) transfer panel.',
                'is_active' => true,
            ], $admin->id);
            $reminderService->syncForPlan($p);
            $plans['GEN2_200'] = $p;
        }

        // -------------------------------------------------------------
        // 2. Maintenance Records (12 Records: Completed, InProgress, Scheduled)
        // -------------------------------------------------------------
        $recordsConfig = [
            // 1. Completed: CAT 320D 250h Service
            [
                'asset' => $assets['EQ-EXC-001'] ?? null,
                'plan' => $plans['CAT_250'] ?? null,
                'type' => 'preventive',
                'days_ago' => 12,
                'desc' => 'Scheduled 250-hour routine servicing completed by BanglaCAT engineers.',
                'vendor' => 'Bangla Trac (BanglaCAT) Service Division',
                'status' => 'completed',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Mobil Delvac 15W-40 (28L)', 'quantity' => 28, 'unit_cost' => 420.00, 'notes' => 'Caterpillar spec'],
                    ['cost_category' => 'parts', 'item_name' => 'CAT 1R-1808 Oil Filter', 'quantity' => 1, 'unit_cost' => 3500.00, 'notes' => 'OEM filter'],
                    ['cost_category' => 'labor', 'item_name' => 'BanglaCAT Mobile Tech Service Callout', 'quantity' => 1, 'unit_cost' => 8500.00, 'notes' => 'Field labor 4h'],
                ],
            ],
            // 2. Completed: Perkins 150kVA Generator 150h Service
            [
                'asset' => $assets['EQ-GEN-001'] ?? null,
                'plan' => $plans['PRK_150'] ?? null,
                'type' => 'preventive',
                'days_ago' => 10,
                'desc' => 'Routine 150-hour generator lube change and radiator coil flushing.',
                'vendor' => 'CapitalIcon In-House Plant Technician (Faruk)',
                'status' => 'completed',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Perkins 2654403 Oil Filter', 'quantity' => 1, 'unit_cost' => 2800.00, 'notes' => 'In-house store'],
                    ['cost_category' => 'parts', 'item_name' => '15W-40 Diesel Lube Oil (18L)', 'quantity' => 18, 'unit_cost' => 400.00, 'notes' => 'In-house store'],
                ],
            ],
            // 3. Completed: Isuzu Dump Truck 5,000 km Service
            [
                'asset' => $assets['EQ-TRK-001'] ?? null,
                'plan' => $plans['ISZ_5K'] ?? null,
                'type' => 'preventive',
                'days_ago' => 8,
                'desc' => 'Periodic 5,000 km brake shoe adjustment, engine oil change, and grease nipples.',
                'vendor' => 'M/S Uttara Auto Motors Workshop',
                'status' => 'completed',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Heavy Duty 20W-50 Engine Oil (14L)', 'quantity' => 14, 'unit_cost' => 380.00, 'notes' => 'Workshop supply'],
                    ['cost_category' => 'parts', 'item_name' => 'Isuzu Genuine Oil Filter Element', 'quantity' => 1, 'unit_cost' => 2200.00, 'notes' => 'OEM'],
                    ['cost_category' => 'labor', 'item_name' => 'Chassis Lubrication & Brake Tune-up', 'quantity' => 1, 'unit_cost' => 3500.00, 'notes' => 'Labor charge'],
                ],
            ],
            // 4. Completed: Sany Concrete Pump 200h Overhaul
            [
                'asset' => $assets['EQ-PMP-001'] ?? null,
                'plan' => $plans['SNY_200'] ?? null,
                'type' => 'preventive',
                'days_ago' => 6,
                'desc' => 'Spectacle plate clearance adjusted and water box piston seals replaced.',
                'vendor' => 'Sany Heavy Service Team Dhaka',
                'status' => 'completed',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Sany Delivery Piston Polyurethane Seal', 'quantity' => 2, 'unit_cost' => 4500.00, 'notes' => 'Pair for twin cylinders'],
                    ['cost_category' => 'labor', 'item_name' => 'Sany Field Technician Calibration', 'quantity' => 1, 'unit_cost' => 6000.00, 'notes' => 'Calibration and pressure test'],
                ],
            ],
            // 5. Completed: Bomag Roller Drum Oil Replacement
            [
                'asset' => $assets['EQ-ROLR-001'] ?? null,
                'plan' => $plans['BMG_250'] ?? null,
                'type' => 'preventive',
                'days_ago' => 5,
                'desc' => 'Drum exciter housing gear oil replacement and hydraulic oil top up.',
                'vendor' => 'CapitalIcon Mechanical Team',
                'status' => 'completed',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Mobilube HD 85W-140 Gear Oil (12L)', 'quantity' => 12, 'unit_cost' => 480.00, 'notes' => 'Exciter housing oil'],
                ],
            ],
            // 6. Completed: Hitachi ZX200 Track Tension Repair (Corrective)
            [
                'asset' => $assets['EQ-EXC-002'] ?? null,
                'plan' => null,
                'type' => 'corrective',
                'days_ago' => 4,
                'desc' => 'Left track adjuster grease valve seal replacement and track link alignment.',
                'vendor' => 'Bengal Heavy Equipment Workshop',
                'status' => 'completed',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'High Pressure Track Grease Valve Kit', 'quantity' => 1, 'unit_cost' => 3200.00, 'notes' => 'OEM valve assembly'],
                    ['cost_category' => 'labor', 'item_name' => 'Track Master Mechanic Labor', 'quantity' => 1, 'unit_cost' => 4000.00, 'notes' => 'Track repair labor'],
                ],
            ],
            // 7. Completed: Schwing Mixer Chute Liner Weld (Corrective)
            [
                'asset' => $assets['EQ-MIX-001'] ?? null,
                'plan' => null,
                'type' => 'corrective',
                'days_ago' => 3,
                'desc' => 'Discharge swivel chute wear plate re-welding and hardening.',
                'vendor' => 'In-House Site Welder (Momin)',
                'status' => 'completed',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Hardox 400 Wear Plate Strips (2 pcs)', 'quantity' => 2, 'unit_cost' => 2500.00, 'notes' => 'Liner plate'],
                ],
            ],
            // 8. In Progress: JCB 3DX Backhoe Loader Hydraulic Cylinder Overhaul
            [
                'asset' => $assets['EQ-BKH-001'] ?? null,
                'plan' => null,
                'type' => 'corrective',
                'days_ago' => 2,
                'desc' => 'Boom main lift cylinder hydraulic gland seal replacement and line bleeding.',
                'vendor' => 'M/S Uttara Hydraulic & Engineering Works',
                'status' => 'in_progress',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'JCB Hydraulic Cylinder Seal Kit', 'quantity' => 1, 'unit_cost' => 6500.00, 'notes' => 'Imported OEM kit'],
                    ['cost_category' => 'parts', 'item_name' => 'ISO VG 68 Hydraulic Oil (40L)', 'quantity' => 40, 'unit_cost' => 380.00, 'notes' => 'Top-up fluid'],
                    ['cost_category' => 'labor', 'item_name' => 'Hydraulic Fitter Specialist Charge', 'quantity' => 1, 'unit_cost' => 5000.00, 'notes' => 'Bench overhaul'],
                ],
            ],
            // 9. In Progress: Atlas Copco Compressor Air Hose & Valve Check
            [
                'asset' => $assets['EQ-CMP-001'] ?? null,
                'plan' => null,
                'type' => 'corrective',
                'days_ago' => 1,
                'desc' => 'Minimum pressure valve spring replacement and regulator diaphragm tuning.',
                'vendor' => 'CapitalIcon Plant Division',
                'status' => 'in_progress',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Pressure Valve Rebuild Kit', 'quantity' => 1, 'unit_cost' => 4200.00, 'notes' => 'Kit'],
                ],
            ],
            // 10. Scheduled: Zoomlion Crane 250h Periodic Service
            [
                'asset' => $assets['EQ-CRN-002'] ?? null,
                'plan' => null,
                'type' => 'preventive',
                'days_ago' => 0,
                'desc' => 'Upcoming 250-hour crane winch gearbox oil and wire rope greasing.',
                'vendor' => 'Zoomlion Authorized Service Bangladesh',
                'status' => 'scheduled',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Wire Rope Protective Lubricant (20kg)', 'quantity' => 1, 'unit_cost' => 5400.00, 'notes' => 'Special crane wire lube'],
                ],
            ],
            // 11. Scheduled: Mahindra Pickup 5,000 km Lube Service
            [
                'asset' => $assets['EQ-VEH-002'] ?? null,
                'plan' => null,
                'type' => 'preventive',
                'days_ago' => 0,
                'desc' => 'Scheduled 45,000 km oil change and brake rotor inspection.',
                'vendor' => 'Mahindra Motors Service Center',
                'status' => 'scheduled',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Synthetic 5W-30 Engine Oil (6L)', 'quantity' => 6, 'unit_cost' => 750.00, 'notes' => 'Engine oil'],
                ],
            ],
            // 12. Scheduled: Dynapac Walk-Behind Roller Lube Service
            [
                'asset' => $assets['EQ-ROLR-002'] ?? null,
                'plan' => null,
                'type' => 'preventive',
                'days_ago' => 0,
                'desc' => '150-hour scheduled trench roller diesel filter and exciter oil change.',
                'vendor' => 'CapitalIcon Mechanical Team',
                'status' => 'scheduled',
                'costs' => [
                    ['cost_category' => 'parts', 'item_name' => 'Hatz Diesel Fuel Filter', 'quantity' => 1, 'unit_cost' => 1600.00, 'notes' => 'Engine filter'],
                ],
            ],
        ];

        foreach ($recordsConfig as $cfg) {
            $asset = $cfg['asset'];
            if (! $asset) {
                continue;
            }

            // Ensure machine status allows createDraft
            $asset->update(['working_status' => EquipmentStatus::Available->value]);

            $meterHours = $asset->current_hour_meter;
            $meterMiles = $asset->current_mileage;

            $rec = $recordService->createDraft($asset, [
                'maintenance_plan_id' => $cfg['plan']?->id,
                'maintenance_type' => $cfg['type'],
                'service_date' => now()->subDays($cfg['days_ago'])->toDateString(),
                'current_hour_meter' => $meterHours,
                'current_mileage' => $meterMiles,
                'maintenance_description' => $cfg['desc'],
                'technician_vendor_name' => $cfg['vendor'],
                'remarks' => 'Maintenance record logged by plant supervisor.',
                'cost_items' => $cfg['costs'],
            ], $admin);

            if ($cfg['status'] === 'scheduled') {
                continue;
            }

            // Submit for approval
            $rec = $recordService->submitForApproval($rec, $admin);
            $appReq = $rec->approvalRequests()->latest('id')->first();
            if ($appReq) {
                $appReq = $approvalService->approve($appReq, $siteManager, 'Verified maintenance requirement.');
                $appReq = $approvalService->approve($appReq, $siteOfficeAdmin, 'Approved maintenance budget and service invoice.');
                $maintApprovalService->syncFromApprovalRequest($appReq, $siteOfficeAdmin->id);
            }

            $rec->refresh();

            // Start maintenance
            $rec = $recordService->start($rec, [
                'started_at' => now()->subDays($cfg['days_ago'])->setTime(8, 30),
                'current_hour_meter' => $meterHours,
                'current_mileage' => $meterMiles,
                'remarks' => 'Technicians deployed on machine.',
            ], $admin);

            if ($cfg['status'] === 'in_progress') {
                continue;
            }

            // Complete maintenance
            $rec = $recordService->complete($rec, [
                'completed_at' => now()->subDays($cfg['days_ago'])->setTime(15, 0),
                'service_date' => now()->subDays($cfg['days_ago'])->toDateString(),
                'current_hour_meter' => $meterHours,
                'current_mileage' => $meterMiles,
                'remarks' => 'Machine tested under operational load. Servicing certified complete.',
            ], $admin);
        }

        // Process reminders across all 12 maintenance plans
        $reminderService->processUpcomingAndOverdue();

        $this->command?->info('✅ Equipment maintenance (12 plans, 12 records, reminders synced) seeded.');
    }
}
