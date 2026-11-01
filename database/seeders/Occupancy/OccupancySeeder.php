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
        $admin = User::query()->where('email', env('SUPER_ADMIN_EMAIL', 'admin@erp.com'))->first() ?? User::query()->first();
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
            // 1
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
            // 2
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
            // 3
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
            // 4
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
                    'allocation_area' => 'Worker Camp Barrack B - Room 101, Bed 01',
                    'allocated_from' => now()->subMonth()->toDateString(),
                    'expected_release_date' => now()->addMonths(3)->toDateString(),
                    'reason' => 'Masonry team leader on-site camp accommodation.',
                    'remarks' => 'Locker #11 assigned.',
                ],
            ],
            // 5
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
                    'allocation_area' => 'Worker Camp Barrack B - Room 101, Bed 02',
                    'allocated_from' => now()->subMonth()->toDateString(),
                    'expected_release_date' => now()->addMonths(3)->toDateString(),
                    'reason' => 'Carpentry and shuttering team head on-site accommodation.',
                    'remarks' => 'Locker #12 assigned.',
                ],
            ],
            // 6
            [
                'occupant_name' => 'Mominul Islam',
                'identity_number' => 'NID-66329012',
                'contact_number' => '01718000099',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Steel Fixer Team',
                'address' => 'Sirajganj',
                'emergency_contact_name' => 'Amena Khatun',
                'emergency_contact_number' => '01718000100',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Worker Camp Barrack B - Room 102, Bed 01',
                    'allocated_from' => now()->subDays(25)->toDateString(),
                    'expected_release_date' => now()->addMonths(2)->toDateString(),
                    'reason' => 'Steel fixer foreman camp lodging.',
                    'remarks' => 'Locker #13 assigned.',
                ],
            ],
            // 7
            [
                'occupant_name' => 'Rashidul Hasan',
                'identity_number' => 'NID-55418902',
                'contact_number' => '01718000101',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Bar Bending Crew',
                'address' => 'Pabna',
                'emergency_contact_name' => 'Shahana Begum',
                'emergency_contact_number' => '01718000102',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Worker Camp Barrack B - Room 102, Bed 02',
                    'allocated_from' => now()->subDays(25)->toDateString(),
                    'expected_release_date' => now()->addMonths(2)->toDateString(),
                    'reason' => 'Senior bar bender night shift accommodation.',
                    'remarks' => 'Locker #14 assigned.',
                ],
            ],
            // 8
            [
                'occupant_name' => 'Sohag Ali',
                'identity_number' => 'NID-44519023',
                'contact_number' => '01718000103',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Apex Electrical Unit',
                'address' => 'Narsingdi',
                'emergency_contact_name' => 'Rozina Akter',
                'emergency_contact_number' => '01718000104',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Worker Camp Barrack B - Room 103, Bed 01',
                    'allocated_from' => now()->subDays(20)->toDateString(),
                    'expected_release_date' => now()->addMonths(3)->toDateString(),
                    'reason' => 'Substation electrical technician stay.',
                    'remarks' => 'Locker #15 assigned.',
                ],
            ],
            // 9
            [
                'occupant_name' => 'Jamil Ahmed',
                'identity_number' => 'NID-33618934',
                'contact_number' => '01718000105',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Padma Plumbing Unit',
                'address' => 'Comilla',
                'emergency_contact_name' => 'Hasina Begum',
                'emergency_contact_number' => '01718000106',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Worker Camp Barrack B - Room 103, Bed 02',
                    'allocated_from' => now()->subDays(20)->toDateString(),
                    'expected_release_date' => now()->addMonths(3)->toDateString(),
                    'reason' => 'Lead plumber site drainage stay.',
                    'remarks' => 'Locker #16 assigned.',
                ],
            ],
            // 10
            [
                'occupant_name' => 'Md. Shamsul Huda',
                'identity_number' => 'NID-1976269144',
                'email' => 'shamsul@apexelectrical.test',
                'contact_number' => '01718000022',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Apex Electrical & Engineering Ltd',
                'address' => 'Motijheel, Dhaka',
                'emergency_contact_name' => 'Nasima Huda',
                'emergency_contact_number' => '01718000023',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'MEP Contractor Project Cabin S-03',
                    'allocated_from' => now()->subMonth()->toDateString(),
                    'expected_release_date' => now()->addMonths(4)->toDateString(),
                    'reason' => 'Electrical project manager coordination cabin.',
                    'remarks' => 'Keys issued.',
                ],
            ],
            // 11
            [
                'occupant_name' => 'Engr. Nazmul Haque (Materials QA/QC Lab)',
                'identity_number' => 'NID-1985269155',
                'email' => 'nazmul.qa@capitalicon.test',
                'contact_number' => '01714000111',
                'type' => OccupantType::Staff->value,
                'company_name' => 'CapitalIcon Construction Ltd',
                'address' => 'Mirpur DOHS, Dhaka',
                'emergency_contact_name' => 'Rabeya Haque',
                'emergency_contact_number' => '01714000112',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Field Testing Lab & Living Quarters L-01',
                    'allocated_from' => now()->subMonths(2)->toDateString(),
                    'expected_release_date' => now()->addMonths(6)->toDateString(),
                    'reason' => 'On-site concrete cylinder crushing and slump test oversight.',
                    'remarks' => 'Calibrated testing equipment safe access pass.',
                ],
            ],
            // 12
            [
                'occupant_name' => 'Kamal Uddin Ahmed (Crown Cement Tech Rep)',
                'identity_number' => 'NID-1979269166',
                'email' => 'techsupport@crowncement.test',
                'contact_number' => '01715000002',
                'type' => OccupantType::Vendor->value,
                'company_name' => 'Crown Cement PLC',
                'address' => 'Banani, Dhaka',
                'emergency_contact_name' => 'Dilara Ahmed',
                'emergency_contact_number' => '01715000022',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Vendor Technical Advisory Desk V-01',
                    'allocated_from' => now()->subDays(15)->toDateString(),
                    'expected_release_date' => now()->addDays(15)->toDateString(),
                    'reason' => 'High early strength mix design validation and slump retention audit.',
                    'remarks' => 'Visitor pass #VND-104.',
                ],
            ],
            // 13
            [
                'occupant_name' => 'Zillur Rahman (Facade Project Lead)',
                'identity_number' => 'NID-1982269177',
                'email' => 'zillur@modernfacade.test',
                'contact_number' => '01718000033',
                'type' => OccupantType::Contractor->value,
                'company_name' => 'Modern Aluminium & Facade Engineering',
                'address' => 'Tejgaon, Dhaka',
                'emergency_contact_name' => 'Monira Rahman',
                'emergency_contact_number' => '01718000034',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Facade Engineering Cabin S-04',
                    'allocated_from' => now()->subDays(10)->toDateString(),
                    'expected_release_date' => now()->addMonths(5)->toDateString(),
                    'reason' => 'Curtain wall bracket setting out coordination.',
                    'remarks' => 'Drafting desk allocated.',
                ],
            ],
            // 14
            [
                'occupant_name' => 'Dr. Enamul Kabir (BUET Geotech Consultant)',
                'identity_number' => 'NID-1965269012',
                'email' => 'enamul.soil@buet.test',
                'contact_number' => '01713000999',
                'type' => OccupantType::Consultant->value,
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
            // 15
            [
                'occupant_name' => 'Engr. Shahadat Hossain (Third-Party Safety Auditor)',
                'identity_number' => 'NID-1972269088',
                'email' => 'shahadat.safety@bureauveritas.test',
                'contact_number' => '01713000888',
                'type' => OccupantType::Consultant->value,
                'company_name' => 'Bureau Veritas Bangladesh',
                'address' => 'Gulshan-2, Dhaka',
                'emergency_contact_name' => 'Nusrat Hossain',
                'emergency_contact_number' => '01713000887',
                'status' => 'active',
                'allocation' => [
                    'site_id' => $site->id,
                    'allocation_area' => 'Guest Inspection Cabin G-02',
                    'allocated_from' => now()->subDays(18)->toDateString(),
                    'expected_release_date' => now()->subDays(4)->toDateString(),
                    'reason' => 'Quarterly OSHA scaffolding and tower crane structural audit.',
                    'remarks' => 'Full site PPE clearance granted.',
                ],
                'release' => [
                    'release_date' => now()->subDays(4)->toDateString(),
                    'reason' => 'Safety audit concluded and certificates issued.',
                    'remarks' => 'Keys returned.',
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

        $this->command?->info('✅ Occupancy and allocations (15 records) seeded.');
    }
}
