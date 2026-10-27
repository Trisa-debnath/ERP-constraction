<?php

namespace Database\Seeders;

use App\Enums\ConstructionRole;
use App\Models\LabourAttendance;
use App\Models\Labourer;
use App\Models\Site;
use App\Models\Subcontractor;
use App\Models\SubcontractorAdvance;
use App\Models\SubcontractorContract;
use App\Models\User;
use App\Modules\Labour\Services\WeeklyPayrollService;
use App\Modules\Subcontractors\Services\PaymentCertificateService;
use App\Modules\Subcontractors\Services\SubcontractorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SubcontractorLabourDemoSeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first() ?? Site::query()->orderBy('id')->first();
        $actor = User::role(ConstructionRole::SuperAdministrator->value)->first() ?? User::query()->first();

        if (! $site || ! $actor) {
            $this->command?->warn('SubcontractorLabourDemoSeeder skipped — no site or user found.');

            return;
        }

        if (Subcontractor::query()->exists() || Labourer::query()->exists()) {
            return;
        }

        $subcontractorService = app(SubcontractorService::class);
        $certificateService = app(PaymentCertificateService::class);
        $payrollService = app(WeeklyPayrollService::class);

        // -------------------------------------------------------------
        // 1. Subcontractors
        // -------------------------------------------------------------
        $bengalPiling = $subcontractorService->createSubcontractor([
            'subcontractor_code' => 'SC-1001',
            'name' => 'Bengal Foundation & Piling Ltd',
            'type' => 'company',
            'contact_person' => 'Engr. Tareq Mahmud',
            'phone' => '01718000011',
            'kra_pin' => 'TIN-BFP-2015-88',
            'id_passport_no' => 'C-89210-DH',
            'is_vat_registered' => true,
            'status' => 'active',
        ], $actor);

        $apexElectrical = $subcontractorService->createSubcontractor([
            'subcontractor_code' => 'SC-1002',
            'name' => 'Apex Electrical & Engineering Ltd',
            'type' => 'company',
            'contact_person' => 'Md. Shamsul Huda',
            'phone' => '01718000022',
            'kra_pin' => 'TIN-AEE-2018-44',
            'id_passport_no' => 'C-77412-DH',
            'is_vat_registered' => true,
            'status' => 'active',
        ], $actor);

        $modernFacade = $subcontractorService->createSubcontractor([
            'subcontractor_code' => 'SC-1003',
            'name' => 'Modern Aluminium & Facade Engineering',
            'type' => 'company',
            'contact_person' => 'Zillur Rahman',
            'phone' => '01718000033',
            'kra_pin' => 'TIN-MAF-2020-19',
            'id_passport_no' => 'C-66321-DH',
            'is_vat_registered' => false,
            'status' => 'active',
        ], $actor);

        $uzzalShuttering = $subcontractorService->createSubcontractor([
            'subcontractor_code' => 'SC-1004',
            'name' => 'Uzzal Mia Shuttering Works',
            'type' => 'individual',
            'contact_person' => 'Uzzal Mia',
            'phone' => '01718000044',
            'kra_pin' => 'TIN-UZM-1988-02',
            'id_passport_no' => 'NID-1988269145',
            'is_vat_registered' => false,
            'status' => 'active',
        ], $actor);

        // -------------------------------------------------------------
        // 2. Contracts
        // -------------------------------------------------------------
        $c1 = $subcontractorService->createContract([
            'subcontractor_id' => $bengalPiling->id,
            'site_id' => $site->id,
            'title' => 'Cast-in-situ Bored Piling and Diaphragm Wall Package',
            'scope_description' => 'Construction of 120 bored cast-in-situ piles (800mm dia) and perimeter diaphragm retaining wall including bentonite mud circulation.',
            'contract_value' => 8500000,
            'retention_percent' => 10,
            'withholding_percent' => 3,
            'advance_amount' => 850000,
            'start_date' => now()->subMonths(3)->toDateString(),
            'end_date' => now()->addMonths(3)->toDateString(),
            'status' => 'active',
        ], $actor);

        $c2 = $subcontractorService->createContract([
            'subcontractor_id' => $apexElectrical->id,
            'site_id' => $site->id,
            'title' => 'Electrical Substation and Power Distribution Works',
            'scope_description' => '11kV substation installation, HT switchgear, 1000kVA transformer, and main power distribution board risers.',
            'contract_value' => 3200000,
            'retention_percent' => 10,
            'withholding_percent' => 3,
            'advance_amount' => 300000,
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->addMonths(5)->toDateString(),
            'status' => 'active',
        ], $actor);

        $c3 = $subcontractorService->createContract([
            'subcontractor_id' => $modernFacade->id,
            'site_id' => $site->id,
            'title' => 'Curtain Wall Glazing & External ACP Panelling',
            'scope_description' => 'Double glazed unitised curtain wall fabrication and installation for tower podium levels 1-4.',
            'contract_value' => 4500000,
            'retention_percent' => 10,
            'withholding_percent' => 3,
            'advance_amount' => 0,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonths(6)->toDateString(),
            'status' => 'active',
        ], $actor);

        $c4 = $subcontractorService->createContract([
            'subcontractor_id' => $uzzalShuttering->id,
            'site_id' => $site->id,
            'title' => 'Podium Slab Shuttering & Scaffolding Labour Package',
            'scope_description' => 'Erection, staging, leveling, and dismantling of formwork for basement B1 and ground floor podium slabs.',
            'contract_value' => 1800000,
            'retention_percent' => 5,
            'withholding_percent' => 0,
            'advance_amount' => 100000,
            'start_date' => now()->subMonths(2)->toDateString(),
            'end_date' => now()->addMonths(2)->toDateString(),
            'status' => 'active',
        ], $actor);

        // -------------------------------------------------------------
        // 3. Subcontractor Advances
        // -------------------------------------------------------------
        SubcontractorAdvance::query()->create([
            'contract_id' => $c1->id,
            'amount' => 850000,
            'advance_date' => now()->subMonths(3)->toDateString(),
            'remarks' => 'Mobilization advance disbursed against bank guarantee BG-9912.',
            'created_by' => $actor->id,
        ]);

        SubcontractorAdvance::query()->create([
            'contract_id' => $c2->id,
            'amount' => 300000,
            'advance_date' => now()->subMonth()->toDateString(),
            'remarks' => 'Mobilization advance disbursed for transformer ordering.',
            'created_by' => $actor->id,
        ]);

        // -------------------------------------------------------------
        // 4. Payment Certificates (IPCs)
        // -------------------------------------------------------------
        // Certificate 1 for Bengal Foundation: Approved and Paid
        $cert1 = $certificateService->create($c1, [
            'work_done_percent' => 35,
            'advance_recovery' => 150000,
            'period_from' => now()->subMonths(2)->startOfMonth()->toDateString(),
            'period_to' => now()->subMonth()->endOfMonth()->toDateString(),
            'remarks' => 'IPC #1: 42 bored piles completed and load tested satisfactorily.',
        ], $actor);
        $certificateService->submit($cert1);
        $cert1 = $certificateService->approve($cert1->fresh(), $actor);
        $certificateService->markPaid($cert1);

        // Certificate 2 for Apex Electrical: Submitted / Under Review
        $cert2 = $certificateService->create($c2, [
            'work_done_percent' => 15,
            'advance_recovery' => 50000,
            'period_from' => now()->subMonth()->startOfMonth()->toDateString(),
            'period_to' => now()->subMonth()->endOfMonth()->toDateString(),
            'remarks' => 'IPC #1: Substation civil foundation and trench work completed.',
        ], $actor);
        $certificateService->submit($cert2);

        // -------------------------------------------------------------
        // 5. Site Labourers (10 Realistic Workers Across Skilled & Unskilled)
        // -------------------------------------------------------------
        $labourers = collect([
            ['labour_code' => 'LAB-1001', 'name' => 'Md. Faruk Hossain', 'skill_type' => 'skilled', 'profession' => 'Head Mason', 'daily_rate' => 1200, 'kra_pin' => 'NID-88129045', 'id_no' => 'NID-88129045'],
            ['labour_code' => 'LAB-1002', 'name' => 'Abdul Jalil', 'skill_type' => 'skilled', 'profession' => 'Master Carpenter', 'daily_rate' => 1100, 'kra_pin' => 'NID-77218901', 'id_no' => 'NID-77218901'],
            ['labour_code' => 'LAB-1003', 'name' => 'Mominul Islam', 'skill_type' => 'skilled', 'profession' => 'Steel Fixer', 'daily_rate' => 1050, 'kra_pin' => 'NID-66329012', 'id_no' => 'NID-66329012'],
            ['labour_code' => 'LAB-1004', 'name' => 'Rashidul Hasan', 'skill_type' => 'skilled', 'profession' => 'Steel Fixer', 'daily_rate' => 1050, 'kra_pin' => 'NID-55418902', 'id_no' => 'NID-55418902'],
            ['labour_code' => 'LAB-1005', 'name' => 'Sohag Ali', 'skill_type' => 'skilled', 'profession' => 'Electrician', 'daily_rate' => 1150, 'kra_pin' => 'NID-44519023', 'id_no' => 'NID-44519023'],
            ['labour_code' => 'LAB-1006', 'name' => 'Jamil Ahmed', 'skill_type' => 'skilled', 'profession' => 'Plumber', 'daily_rate' => 1100, 'kra_pin' => 'NID-33618934', 'id_no' => 'NID-33618934'],
            ['labour_code' => 'LAB-1007', 'name' => 'Al-Amin Khan', 'skill_type' => 'unskilled', 'profession' => 'Concrete Helper', 'daily_rate' => 750, 'id_no' => 'NID-22719045'],
            ['labour_code' => 'LAB-1008', 'name' => 'Dulal Mia', 'skill_type' => 'unskilled', 'profession' => 'Bar Bending Helper', 'daily_rate' => 750, 'id_no' => 'NID-11818956'],
            ['labour_code' => 'LAB-1009', 'name' => 'Kuddus Bepari', 'skill_type' => 'unskilled', 'profession' => 'General Site Helper', 'daily_rate' => 700, 'id_no' => 'NID-99919067'],
            ['labour_code' => 'LAB-1010', 'name' => 'Nazrul Islam', 'skill_type' => 'unskilled', 'profession' => 'Shuttering Helper', 'daily_rate' => 750, 'id_no' => 'NID-88818978'],
        ])->map(fn (array $data) => Labourer::query()->create(array_merge($data, [
            'assigned_site_id' => $site->id,
            'status' => 'active',
            'created_by' => $actor->id,
            'updated_by' => $actor->id,
        ])));

        // -------------------------------------------------------------
        // 6. Labour Attendance (Past Saturday -> Friday Week)
        // -------------------------------------------------------------
        [$weekStart, $weekEnd] = $payrollService->weekBounds(now()->subWeek());

        foreach ($labourers as $index => $labourer) {
            // Give 5 to 6 days attendance
            $days = ($index % 3 === 0) ? 5 : 6;
            for ($d = 0; $d < $days; $d++) {
                LabourAttendance::query()->create([
                    'labour_id' => $labourer->id,
                    'site_id' => $site->id,
                    'work_date' => $weekStart->copy()->addDays($d)->toDateString(),
                    'present' => true,
                    'day_value' => 1,
                    'recorded_by' => $actor->id,
                ]);
            }
        }

        // -------------------------------------------------------------
        // 7. Generate Weekly Payroll from Attendance
        // -------------------------------------------------------------
        $payrollService->generate($site->id, $weekStart->copy(), $weekEnd->copy(), $actor);

        $this->command?->info('✅ Subcontractor, contract, advance, IPC, labour, and weekly payroll seeded.');
    }
}
