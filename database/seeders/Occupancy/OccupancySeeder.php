<?php

namespace Database\Seeders\Occupancy;

use App\Enums\OccupancyStatus;
use App\Enums\OccupantType;
use App\Models\Employee;
use App\Models\OccupancyAllocation;
use App\Models\Occupant;
use App\Models\Site;
use App\Models\User;
use App\Modules\Occupancy\Services\OccupancyService;
use Illuminate\Database\Seeder;

class OccupancySeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first() ?? Site::query()->first();
        $admin = User::query()->where('email', 'admin@capitalicon.test')->first() ?? User::query()->first();
        $pmEmployee = Employee::query()->where('employee_number', 'EMP-0002')->first();
        $supervisorEmployee = Employee::query()->where('employee_number', 'EMP-0007')->first();

        if (! $site || ! $admin) {
            $this->command?->warn('OccupancySeeder skipped — site or admin not found.');

            return;
        }

        if (Occupant::query()->exists()) {
            return;
        }

        $service = app(OccupancyService::class);

        $occupantsData = [
            [
                'occupant_name' => 'Engr. Rezaul Karim',
                'identity_number' => 'NID-1981269101',
                'email' => 'rezaul.karim@capitalicon.test',
                'contact_number' => '01711000011',
                'type' => OccupantType::Staff->value,
                'company_name' => 'CapitalIcon Construction Ltd',
                'address' => 'Bashundhara R/A, Dhaka',
                'emergency_contact_name' => 'Sharmin Karim',
                'emergency_contact_number' => '01712000011',
                'linked_employee_id' => $pmEmployee?->id,
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Site Management Cabin A-01 (Executive Suite)',
                    'allocated_from' => now()->subMonths(2)->toDateString(),
                    'expected_release_date' => now()->addMonths(6)->toDateString(),
                    'reason' => 'Project manager full-time site supervision base.',
                    'remarks' => 'Keys and radio set handed over.',
                ],
            ],
            [
                'occupant_name' => 'Engr. Tareq Mahmud',
                'identity_number' => 'NID-1984269188',
                'email' => 'tareq@bengalpiling.test',
                'contact_number' => '01718000011',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Bengal Foundation & Piling Ltd',
                'address' => 'Mirpur, Dhaka',
                'emergency_contact_name' => 'Sultana Mahmud',
                'emergency_contact_number' => '01719000011',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Subcontractor Resident Engineer Office Cabin S-02',
                    'allocated_from' => now()->subMonths(3)->toDateString(),
                    'expected_release_date' => now()->addMonths(3)->toDateString(),
                    'reason' => 'Piling contractor project director station.',
                    'remarks' => 'Includes safety induction badge #SUB-401.',
                ],
            ],
            [
                'occupant_name' => 'Mst. Salma Begum',
                'identity_number' => 'NID-1989269131',
                'email' => 'salma.begum@capitalicon.test',
                'contact_number' => '01711000031',
                'type' => OccupantType::Staff->value,
                'company_name' => 'CapitalIcon Construction Ltd',
                'address' => 'Uttara, Dhaka',
                'emergency_contact_name' => 'Nurul Huda',
                'emergency_contact_number' => '01713000031',
                'linked_employee_id' => $supervisorEmployee?->id,
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Field Supervision Cabin A-03',
                    'allocated_from' => now()->subMonths(2)->toDateString(),
                    'expected_release_date' => now()->addMonths(4)->toDateString(),
                    'reason' => 'Daily workforce dispatch and safety briefing desk.',
                    'remarks' => 'Full site access pass issued.',
                ],
            ],
            [
                'occupant_name' => 'Md. Faruk Hossain',
                'identity_number' => 'NID-88129045',
                'contact_number' => '01718000077',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Civil Labour Works Unit',
                'address' => 'Tangail',
                'emergency_contact_name' => 'Fatema Begum',
                'emergency_contact_number' => '01718000078',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Worker Camp Barrack B - Room 102, Bed 01',
                    'allocated_from' => now()->subMonth()->toDateString(),
                    'expected_release_date' => now()->addMonths(3)->toDateString(),
                    'reason' => 'Masonry team leader on-site camp accommodation.',
                    'remarks' => 'Locker #12 assigned.',
                ],
            ],
            [
                'occupant_name' => 'Abdul Jalil',
                'identity_number' => 'NID-77218901',
                'contact_number' => '01718000088',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Formwork Staging Group',
                'address' => 'Bogra',
                'emergency_contact_name' => 'Kulsum Bibi',
                'emergency_contact_number' => '01718000089',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Worker Camp Barrack B - Room 102, Bed 02',
                    'allocated_from' => now()->subMonth()->toDateString(),
                    'expected_release_date' => now()->addMonths(3)->toDateString(),
                    'reason' => 'Carpentry and shuttering team head on-site accommodation.',
                    'remarks' => 'Locker #14 assigned.',
                ],
            ],
            [
                'occupant_name' => 'Dr. Enamul Kabir (BUET Consultant)',
                'identity_number' => 'NID-1965269012',
                'email' => 'enamul.soil@buet.test',
                'contact_number' => '01713000999',
                'type' => OccupantType::Visitor->value,
                'company_name' => 'Geotechnical & Structural Advisory Services',
                'address' => 'Palashi, BUET Campus, Dhaka',
                'emergency_contact_name' => 'Prof. Nasreen Kabir',
                'emergency_contact_number' => '01713000998',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Guest Inspection Cabin G-01',
                    'allocated_from' => now()->subDays(25)->toDateString(),
                    'expected_release_date' => now()->subDays(10)->toDateString(),
                    'reason' => 'Independent plate load test and pile integrity testing audit stay.',
                    'remarks' => 'Special inspection suite with drafting desk.',
                ],
                'release' => [
                    'release_date' => now()->subDays(10)->toDateString(),
                    'reason' => 'Soil testing program completed and preliminary report handed over.',
                    'remarks' => 'Keys returned in good condition.',
                ],
            ],
        ];

        foreach ($occupantsData as $data) {
            $alloc = $data['allocation'];
            $rel = $data['release'] ?? null;
            unset($data['allocation'], $data['release']);

            $occupant = $service->createOccupant($data, $admin->id);
            $service->allocate($occupant, $alloc, $admin->id);

            if ($rel) {
                $service->release($occupant, $rel, $admin->id);
            }
        }

        $this->command?->info('✅ Occupancy and allocations seeded.');
    }
}
