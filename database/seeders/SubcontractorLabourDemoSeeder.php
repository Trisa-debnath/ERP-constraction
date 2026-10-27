<?php

namespace Database\Seeders;

use App\Enums\ConstructionRole;
use App\Models\LabourAttendance;
use App\Models\Labourer;
use App\Models\Site;
use App\Models\Subcontractor;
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
        $site = Site::query()->orderBy('id')->first();
        $actor = User::role(ConstructionRole::SuperAdministrator->value)->first() ?? User::query()->first();

        if (! $site || ! $actor) {
            $this->command?->warn('SubcontractorLabourDemoSeeder skipped — no site or user found.');

            return;
        }

        if (Subcontractor::query()->exists() || Labourer::query()->exists()) {
            $this->command?->info('SubcontractorLabourDemoSeeder skipped — demo data already present.');

            return;
        }

        $subcontractorService = app(SubcontractorService::class);
        $certificateService = app(PaymentCertificateService::class);
        $payrollService = app(WeeklyPayrollService::class);

        // --- Subcontractors + contracts + a certificate ---
        $acme = $subcontractorService->createSubcontractor([
            'subcontractor_code' => 'SC-1001',
            'name' => 'Acme Builders Ltd',
            'type' => 'company',
            'contact_person' => 'John Kamau',
            'phone' => '0712000111',
            'kra_pin' => 'A001234567Z',
            'id_passport_no' => 'CO-99881',
            'is_vat_registered' => true,
            'status' => 'active',
        ], $actor);

        $mwangi = $subcontractorService->createSubcontractor([
            'subcontractor_code' => 'SC-1002',
            'name' => 'Mwangi Electrical',
            'type' => 'individual',
            'contact_person' => 'Peter Mwangi',
            'phone' => '0722333444',
            'kra_pin' => 'A007654321Z',
            'id_passport_no' => '22334455',
            'is_vat_registered' => false,
            'status' => 'active',
        ], $actor);

        $contract = $subcontractorService->createContract([
            'subcontractor_id' => $acme->id,
            'site_id' => $site->id,
            'title' => 'Block A structural works',
            'scope_description' => 'Foundation, columns and slab for Block A.',
            'contract_value' => 5000000,
            'retention_percent' => 10,
            'withholding_percent' => 3,
            'advance_amount' => 500000,
            'start_date' => now()->subMonths(2)->toDateString(),
            'end_date' => now()->addMonths(4)->toDateString(),
            'status' => 'active',
        ], $actor);

        $subcontractorService->createContract([
            'subcontractor_id' => $mwangi->id,
            'site_id' => $site->id,
            'title' => 'Electrical first fix',
            'contract_value' => 1200000,
            'retention_percent' => 10,
            'withholding_percent' => 3,
            'advance_amount' => 0,
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->addMonths(2)->toDateString(),
            'status' => 'active',
        ], $actor);

        $certificate = $certificateService->create($contract, [
            'work_done_percent' => 25,
            'advance_recovery' => 100000,
            'period_from' => now()->subMonth()->startOfMonth()->toDateString(),
            'period_to' => now()->subMonth()->endOfMonth()->toDateString(),
        ], $actor);
        $certificateService->submit($certificate);
        $certificateService->approve($certificate->fresh(), $actor);

        // --- Labourers + a week of attendance + payroll ---
        $labourers = collect([
            ['labour_code' => 'LAB-1001', 'name' => 'Samuel Otieno', 'skill_type' => 'skilled', 'profession' => 'Mason', 'daily_rate' => 1500, 'kra_pin' => 'A100000001Z', 'id_no' => '30011223'],
            ['labour_code' => 'LAB-1002', 'name' => 'David Kip', 'skill_type' => 'skilled', 'profession' => 'Carpenter', 'daily_rate' => 1400, 'kra_pin' => 'A100000002Z', 'id_no' => '30011224'],
            ['labour_code' => 'LAB-1003', 'name' => 'Grace Njeri', 'skill_type' => 'unskilled', 'profession' => 'Helper', 'daily_rate' => 800, 'id_no' => '30011225'],
        ])->map(fn (array $data) => Labourer::create(array_merge($data, [
            'assigned_site_id' => $site->id,
            'status' => 'active',
            'created_by' => $actor->id,
            'updated_by' => $actor->id,
        ])));

        // Attendance for the previous Saturday->Friday week.
        [$weekStart] = $payrollService->weekBounds(now()->subWeek());
        foreach ($labourers as $index => $labourer) {
            $days = 5 - $index; // 5, 4, 3 days
            for ($d = 0; $d < $days; $d++) {
                LabourAttendance::create([
                    'labour_id' => $labourer->id,
                    'site_id' => $site->id,
                    'work_date' => $weekStart->copy()->addDays($d)->toDateString(),
                    'present' => true,
                    'day_value' => 1,
                    'recorded_by' => $actor->id,
                ]);
            }
        }

        $payrollService->generate($site->id, $weekStart->copy(), $actor);

        $this->command?->info('Subcontractor & labour demo data seeded.');
    }
}
