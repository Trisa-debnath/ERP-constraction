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
        $siteB = Site::query()->where('site_code', 'SITE-MT-B')->first() ?? $site;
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
        // 1. Subcontractors (10 Specialized Trade Contractors)
        // -------------------------------------------------------------
        $subcontractorsData = [
            [
                'code' => 'SC-1001', 'name' => 'Bengal Foundation & Piling Ltd', 'type' => 'company',
                'contact' => 'Engr. Tareq Mahmud', 'phone' => '01718000011', 'tin' => 'TIN-BFP-2015-88',
                'reg' => 'C-89210-DH', 'vat' => true,
            ],
            [
                'code' => 'SC-1002', 'name' => 'Apex Electrical & Engineering Ltd', 'type' => 'company',
                'contact' => 'Md. Shamsul Huda', 'phone' => '01718000022', 'tin' => 'TIN-AEE-2018-44',
                'reg' => 'C-77412-DH', 'vat' => true,
            ],
            [
                'code' => 'SC-1003', 'name' => 'Modern Aluminium & Facade Engineering', 'type' => 'company',
                'contact' => 'Zillur Rahman', 'phone' => '01718000033', 'tin' => 'TIN-MAF-2020-19',
                'reg' => 'C-66321-DH', 'vat' => false,
            ],
            [
                'code' => 'SC-1004', 'name' => 'Uzzal Mia Shuttering Works', 'type' => 'individual',
                'contact' => 'Uzzal Mia', 'phone' => '01718000044', 'tin' => 'TIN-UZM-1988-02',
                'reg' => 'NID-1988269145', 'vat' => false,
            ],
            [
                'code' => 'SC-1005', 'name' => 'Green Earth Excavation & Earthwork', 'type' => 'company',
                'contact' => 'Alhaj Mostafa Kamal', 'phone' => '01718000055', 'tin' => 'TIN-GEE-2012-31',
                'reg' => 'C-55120-DH', 'vat' => true,
            ],
            [
                'code' => 'SC-1006', 'name' => 'Padma Sanitary & Plumbing Solutions', 'type' => 'company',
                'contact' => 'Engr. Nazim Uddin', 'phone' => '01718000066', 'tin' => 'TIN-PSP-2017-52',
                'reg' => 'C-44219-DH', 'vat' => true,
            ],
            [
                'code' => 'SC-1007', 'name' => 'Delta Fire Protection & HVAC Ltd', 'type' => 'company',
                'contact' => 'Khondoker Rafiqul Islam', 'phone' => '01718000077', 'tin' => 'TIN-DFP-2019-63',
                'reg' => 'C-33108-DH', 'vat' => true,
            ],
            [
                'code' => 'SC-1008', 'name' => 'Kader Enterprise Steel Fabrication', 'type' => 'individual',
                'contact' => 'Abdul Kader', 'phone' => '01718000088', 'tin' => 'TIN-KDR-1979-14',
                'reg' => 'NID-1979269188', 'vat' => false,
            ],
            [
                'code' => 'SC-1009', 'name' => 'Meghna Waterproofing & Damp Solutions', 'type' => 'company',
                'contact' => 'Sayed Golam Mostafa', 'phone' => '01718000099', 'tin' => 'TIN-MWS-2021-74',
                'reg' => 'C-22097-DH', 'vat' => false,
            ],
            [
                'code' => 'SC-1010', 'name' => 'Dhaka Marble & Floor Finishes', 'type' => 'company',
                'contact' => 'Shahidul Alam', 'phone' => '01718000000', 'tin' => 'TIN-DMF-2016-85',
                'reg' => 'C-11986-DH', 'vat' => true,
            ],
        ];

        $subs = [];
        foreach ($subcontractorsData as $sData) {
            $subs[$sData['code']] = $subcontractorService->createSubcontractor([
                'subcontractor_code' => $sData['code'],
                'name' => $sData['name'],
                'type' => $sData['type'],
                'contact_person' => $sData['contact'],
                'phone' => $sData['phone'],
                'kra_pin' => $sData['tin'],
                'id_passport_no' => $sData['reg'],
                'is_vat_registered' => $sData['vat'],
                'status' => 'active',
            ], $actor);
        }

        // -------------------------------------------------------------
        // 2. Subcontractor Contracts (10 Contracts)
        // -------------------------------------------------------------
        $contractsConfig = [
            [
                'sub' => 'SC-1001', 'site' => $site,
                'title' => 'Cast-in-situ Bored Piling and Diaphragm Wall Package',
                'scope' => '120 bored cast-in-situ piles (800mm dia) and perimeter diaphragm retaining wall.',
                'val' => 8500000, 'ret' => 10, 'tax' => 3, 'adv' => 850000, 'months_ago' => 4,
            ],
            [
                'sub' => 'SC-1002', 'site' => $site,
                'title' => 'Electrical Substation and Power Distribution Works',
                'scope' => '11kV substation installation, HT switchgear, 1000kVA transformer, and risers.',
                'val' => 3200000, 'ret' => 10, 'tax' => 3, 'adv' => 300000, 'months_ago' => 2,
            ],
            [
                'sub' => 'SC-1003', 'site' => $site,
                'title' => 'Curtain Wall Glazing & External ACP Panelling',
                'scope' => 'Double glazed unitised curtain wall for podium levels 1-4.',
                'val' => 4500000, 'ret' => 10, 'tax' => 3, 'adv' => 400000, 'months_ago' => 1,
            ],
            [
                'sub' => 'SC-1004', 'site' => $site,
                'title' => 'Podium Slab Shuttering & Scaffolding Labour Package',
                'scope' => 'Formwork staging, leveling, and dismantling for basement B1 and podium deck.',
                'val' => 1800000, 'ret' => 5, 'tax' => 0, 'adv' => 150000, 'months_ago' => 3,
            ],
            [
                'sub' => 'SC-1005', 'site' => $site,
                'title' => 'Deep Basement Excavation & Soil Cartage Package',
                'scope' => 'Bulk pit excavation 38,000 cu.m and disposal to approved dumping zone.',
                'val' => 5200000, 'ret' => 5, 'tax' => 3, 'adv' => 500000, 'months_ago' => 5,
            ],
            [
                'sub' => 'SC-1006', 'site' => $site,
                'title' => 'Sanitary Plumbing and Stormwater Drainage Risers',
                'scope' => 'Complete internal plumbing, soil/waste stacks, and basement dewatering pumps.',
                'val' => 2400000, 'ret' => 10, 'tax' => 3, 'adv' => 200000, 'months_ago' => 2,
            ],
            [
                'sub' => 'SC-1007', 'site' => $site,
                'title' => 'Fire Hydrant, Sprinkler System & Mechanical Ventilation',
                'scope' => 'Basement car park sprinkler mains, smoke exhaust blowers, and fire pump set.',
                'val' => 3900000, 'ret' => 10, 'tax' => 3, 'adv' => 350000, 'months_ago' => 1,
            ],
            [
                'sub' => 'SC-1008', 'site' => $site,
                'title' => 'Roof Steel Truss & Skylight Structural Fabrication',
                'scope' => 'Structural steel frame fabrication, blast cleaning, primer coating and erection.',
                'val' => 2800000, 'ret' => 10, 'tax' => 0, 'adv' => 250000, 'months_ago' => 1,
            ],
            [
                'sub' => 'SC-1009', 'site' => $site,
                'title' => 'Basement Retaining Wall & Raft Waterproofing Membrane',
                'scope' => 'Pre-applied HDPE waterproofing membrane and crystal waterproofing slurry coats.',
                'val' => 1950000, 'ret' => 10, 'tax' => 0, 'adv' => 180000, 'months_ago' => 3,
            ],
            [
                'sub' => 'SC-1010', 'site' => $siteB,
                'title' => 'Tower Common Area Floor Tile and Granite Works',
                'scope' => 'Granite treads for staircases and 600x600 porcelain floor tiling.',
                'val' => 3600000, 'ret' => 10, 'tax' => 3, 'adv' => 300000, 'months_ago' => 1,
            ],
        ];

        $contracts = [];
        foreach ($contractsConfig as $cCfg) {
            $sub = $subs[$cCfg['sub']] ?? null;
            if (! $sub) {
                continue;
            }
            $c = $subcontractorService->createContract([
                'subcontractor_id' => $sub->id,
                'site_id' => $cCfg['site']->id,
                'title' => $cCfg['title'],
                'scope_description' => $cCfg['scope'],
                'contract_value' => $cCfg['val'],
                'retention_percent' => $cCfg['ret'],
                'withholding_percent' => $cCfg['tax'],
                'advance_amount' => $cCfg['adv'],
                'start_date' => now()->subMonths($cCfg['months_ago'])->toDateString(),
                'end_date' => now()->addMonths(6)->toDateString(),
                'status' => 'active',
            ], $actor);

            $contracts[$cCfg['sub']] = $c;

            // -------------------------------------------------------------
            // 3. Subcontractor Advances (10 Advances)
            // -------------------------------------------------------------
            SubcontractorAdvance::query()->create([
                'contract_id' => $c->id,
                'amount' => $cCfg['adv'],
                'advance_date' => now()->subMonths($cCfg['months_ago'])->toDateString(),
                'remarks' => sprintf('Mobilization advance for %s disbursed against bank guarantee.', $cCfg['title']),
                'created_by' => $actor->id,
            ]);
        }

        // -------------------------------------------------------------
        // 4. Payment Certificates (IPCs - 10 Certificates)
        // -------------------------------------------------------------
        $ipcConfig = [
            ['sub' => 'SC-1001', 'pct' => 35, 'rec' => 150000, 'from_days' => 60, 'to_days' => 30, 'state' => 'paid', 'desc' => 'IPC #1: 42 bored piles completed and load tested.'],
            ['sub' => 'SC-1001', 'pct' => 65, 'rec' => 200000, 'from_days' => 30, 'to_days' => 5, 'state' => 'approved', 'desc' => 'IPC #2: 80 bored piles and diaphragm wall capping.'],
            ['sub' => 'SC-1002', 'pct' => 20, 'rec' => 60000, 'from_days' => 45, 'to_days' => 15, 'state' => 'paid', 'desc' => 'IPC #1: Substation civil works & cable trenching.'],
            ['sub' => 'SC-1002', 'pct' => 40, 'rec' => 60000, 'from_days' => 15, 'to_days' => 2, 'state' => 'submitted', 'desc' => 'IPC #2: HT panel installation and transformer positioning.'],
            ['sub' => 'SC-1004', 'pct' => 40, 'rec' => 50000, 'from_days' => 60, 'to_days' => 25, 'state' => 'paid', 'desc' => 'IPC #1: Basement B2 slab shuttering.'],
            ['sub' => 'SC-1004', 'pct' => 75, 'rec' => 50000, 'from_days' => 25, 'to_days' => 3, 'state' => 'approved', 'desc' => 'IPC #2: Basement B1 and ground floor podium deck staging.'],
            ['sub' => 'SC-1005', 'pct' => 60, 'rec' => 200000, 'from_days' => 90, 'to_days' => 45, 'state' => 'paid', 'desc' => 'IPC #1: Bulk excavation 22,000 cu.m completed.'],
            ['sub' => 'SC-1005', 'pct' => 100, 'rec' => 300000, 'from_days' => 45, 'to_days' => 10, 'state' => 'paid', 'desc' => 'IPC #2: Final basement pit trimming and bottom gravel layer.'],
            ['sub' => 'SC-1006', 'pct' => 25, 'rec' => 50000, 'from_days' => 40, 'to_days' => 10, 'state' => 'approved', 'desc' => 'IPC #1: Basement vertical pipe risers installed.'],
            ['sub' => 'SC-1009', 'pct' => 50, 'rec' => 80000, 'from_days' => 50, 'to_days' => 15, 'state' => 'submitted', 'desc' => 'IPC #1: Blind side waterproofing membrane on retaining walls.'],
        ];

        foreach ($ipcConfig as $ipc) {
            $c = $contracts[$ipc['sub']] ?? null;
            if (! $c) {
                continue;
            }

            $cert = $certificateService->create($c, [
                'work_done_percent' => $ipc['pct'],
                'advance_recovery' => $ipc['rec'],
                'period_from' => now()->subDays($ipc['from_days'])->toDateString(),
                'period_to' => now()->subDays($ipc['to_days'])->toDateString(),
                'remarks' => $ipc['desc'],
            ], $actor);

            $certificateService->submit($cert);

            if ($ipc['state'] === 'approved' || $ipc['state'] === 'paid') {
                $cert = $certificateService->approve($cert->fresh(), $actor);
            }

            if ($ipc['state'] === 'paid') {
                $certificateService->markPaid($cert->fresh());
            }
        }

        // -------------------------------------------------------------
        // 5. Site Labourers (15 Realistic Workers: Skilled & Unskilled)
        // -------------------------------------------------------------
        $labourers = collect([
            ['labour_code' => 'LAB-1001', 'name' => 'Md. Faruk Hossain', 'skill_type' => 'skilled', 'profession' => 'Head Mason', 'daily_rate' => 1200, 'id_no' => 'NID-88129045'],
            ['labour_code' => 'LAB-1002', 'name' => 'Abdul Jalil', 'skill_type' => 'skilled', 'profession' => 'Master Carpenter', 'daily_rate' => 1100, 'id_no' => 'NID-77218901'],
            ['labour_code' => 'LAB-1003', 'name' => 'Mominul Islam', 'skill_type' => 'skilled', 'profession' => 'Steel Fixer Lead', 'daily_rate' => 1050, 'id_no' => 'NID-66329012'],
            ['labour_code' => 'LAB-1004', 'name' => 'Rashidul Hasan', 'skill_type' => 'skilled', 'profession' => 'Bar Bender', 'daily_rate' => 1050, 'id_no' => 'NID-55418902'],
            ['labour_code' => 'LAB-1005', 'name' => 'Sohag Ali', 'skill_type' => 'skilled', 'profession' => 'Electrician', 'daily_rate' => 1150, 'id_no' => 'NID-44519023'],
            ['labour_code' => 'LAB-1006', 'name' => 'Jamil Ahmed', 'skill_type' => 'skilled', 'profession' => 'Plumber', 'daily_rate' => 1100, 'id_no' => 'NID-33618934'],
            ['labour_code' => 'LAB-1007', 'name' => 'Al-Amin Khan', 'skill_type' => 'unskilled', 'profession' => 'Concrete Helper', 'daily_rate' => 750, 'id_no' => 'NID-22719045'],
            ['labour_code' => 'LAB-1008', 'name' => 'Dulal Mia', 'skill_type' => 'unskilled', 'profession' => 'Bar Bending Helper', 'daily_rate' => 750, 'id_no' => 'NID-11818956'],
            ['labour_code' => 'LAB-1009', 'name' => 'Kuddus Bepari', 'skill_type' => 'unskilled', 'profession' => 'General Site Helper', 'daily_rate' => 700, 'id_no' => 'NID-99919067'],
            ['labour_code' => 'LAB-1010', 'name' => 'Nazrul Islam', 'skill_type' => 'unskilled', 'profession' => 'Shuttering Helper', 'daily_rate' => 750, 'id_no' => 'NID-88818978'],
            ['labour_code' => 'LAB-1011', 'name' => 'Shahidul Mollah', 'skill_type' => 'skilled', 'profession' => 'Bricklayer', 'daily_rate' => 1100, 'id_no' => 'NID-77718989'],
            ['labour_code' => 'LAB-1012', 'name' => 'Mokbul Hossain', 'skill_type' => 'skilled', 'profession' => 'Vibrator Operator', 'daily_rate' => 1000, 'id_no' => 'NID-66619090'],
            ['labour_code' => 'LAB-1013', 'name' => 'Fazlu Mia', 'skill_type' => 'unskilled', 'profession' => 'Curing & Cleaning Helper', 'daily_rate' => 700, 'id_no' => 'NID-55518901'],
            ['labour_code' => 'LAB-1014', 'name' => 'Harun-ur-Rashid', 'skill_type' => 'unskilled', 'profession' => 'Aggregate Shovel Helper', 'daily_rate' => 700, 'id_no' => 'NID-44419012'],
            ['labour_code' => 'LAB-1015', 'name' => 'Monirul Islam', 'skill_type' => 'skilled', 'profession' => 'Site Welder', 'daily_rate' => 1200, 'id_no' => 'NID-33318923'],
        ])->map(fn (array $data) => Labourer::query()->create(array_merge($data, [
            'assigned_site_id' => $site->id,
            'status' => 'active',
            'created_by' => $actor->id,
            'updated_by' => $actor->id,
        ])));

        // -------------------------------------------------------------
        // 6. Labour Attendance & Weekly Payrolls (Past 8 Weeks)
        // -------------------------------------------------------------
        for ($w = 8; $w >= 1; $w--) {
            [$wStart, $wEnd] = $payrollService->weekBounds(now()->subWeeks($w));

            foreach ($labourers as $index => $labourer) {
                $days = ($index % 3 === 0) ? 5 : 6;
                for ($d = 0; $d < $days; $d++) {
                    LabourAttendance::query()->create([
                        'labour_id' => $labourer->id,
                        'site_id' => $site->id,
                        'work_date' => $wStart->copy()->addDays($d)->toDateString(),
                        'present' => true,
                        'day_value' => 1,
                        'recorded_by' => $actor->id,
                    ]);
                }
            }

            $payroll = $payrollService->generate($site->id, $wStart->copy(), $wEnd->copy(), $actor);
            if ($w > 1) {
                $payrollService->finalize($payroll);
            }
        }

        $this->command?->info('✅ Subcontractors (10), Contracts (10), Advances (10), IPCs (10), Labourers (15), and Payrolls (8 weeks) seeded.');
    }
}
