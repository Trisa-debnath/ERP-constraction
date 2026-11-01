<?php

namespace Database\Seeders\Progress;

use App\Enums\ProgressReportPeriodType;
use App\Models\Employee;
use App\Models\ProgressReport;
use App\Models\Site;
use App\Models\User;
use App\Modules\Progress\Services\ProgressReportService;
use Illuminate\Database\Seeder;

class ProgressReportSeeder extends Seeder
{
    public function run(): void
    {
        $siteA = Site::query()->where('site_code', 'SITE-MT-A')->first() ?? Site::query()->first();
        $siteB = Site::query()->where('site_code', 'SITE-MT-B')->first() ?? Site::query()->skip(1)->first() ?? $siteA;
        $siteGls = Site::query()->where('site_code', 'SITE-GLS-T1')->first() ?? $siteA;
        $siteEpz = Site::query()->where('site_code', 'SITE-EPZ-W1')->first() ?? $siteB;
        $admin = User::query()->where('email', env('SUPER_ADMIN_EMAIL', 'admin@erp.com'))->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;
        $supervisor = User::query()->where('email', 'salma.begum@capitalicon.test')->first() ?? $admin;
        $supervisorEmp = Employee::query()->where('employee_number', 'EMP-0007')->first();

        if (! $siteA || ! $supervisor) {
            $this->command?->warn('ProgressReportSeeder skipped — site or supervisor not found.');

            return;
        }

        if (ProgressReport::query()->exists()) {
            return;
        }

        $service = app(ProgressReportService::class);

        // -------------------------------------------------------------
        // Array of reports to seed (16 realistic reports)
        // -------------------------------------------------------------
        $reportsConfig = [
            // 1. Site A - Daily 10 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(10)->toDateString(),
                'status' => 'approved',
                'workforce' => 45,
                'pct' => 31.0,
                'completed' => 'Excavation of elevator pit and sump pit completed. Blinding concrete 75mm poured.',
                'in_progress' => 'Laying polythene sheet and water-stop bar along raft construction joints.',
                'summary' => 'Basement bottom pit foundation excavation completed to -8.50m level without ground collapse.',
                'remarks' => 'Groundwater pumping maintained continuously with two submersible pumps.',
                'work_items' => [
                    ['activity_name' => 'Sump & Elevator Pit Excavation', 'location_or_area' => 'Basement B2 Pit', 'planned_quantity' => '120.000', 'completed_quantity' => '120.000', 'unit' => 'cu.m', 'completion_percentage' => 100, 'remarks' => 'Completed by CAT 320D'],
                    ['activity_name' => 'Lean Concrete Blinding', 'location_or_area' => 'Basement B2 Sump', 'planned_quantity' => '18.000', 'completed_quantity' => '18.000', 'unit' => 'cu.m', 'completion_percentage' => 100, 'remarks' => 'PCC 1:3:6 poured and leveled'],
                ],
                'issue_items' => [],
            ],
            // 2. Site A - Daily 9 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(9)->toDateString(),
                'status' => 'approved',
                'workforce' => 48,
                'pct' => 32.2,
                'completed' => 'Waterproofing SBS membrane torching over elevator pit blinding concrete.',
                'in_progress' => 'Fixing 50mm protective screed over membrane.',
                'summary' => 'Substructure waterproofing work advanced on schedule. Quality inspection passed.',
                'remarks' => 'Consultant Engr. Karim inspected membrane lap seams.',
                'work_items' => [
                    ['activity_name' => 'SBS Membrane Waterproofing', 'location_or_area' => 'Elevator Pit Base', 'planned_quantity' => '180.000', 'completed_quantity' => '180.000', 'unit' => 'sq.m', 'completion_percentage' => 100, 'remarks' => 'Torch applied with 100mm overlaps'],
                    ['activity_name' => 'Protective Cement Screed', 'location_or_area' => 'Elevator Pit Base', 'planned_quantity' => '180.000', 'completed_quantity' => '90.000', 'unit' => 'sq.m', 'completion_percentage' => 50, 'remarks' => '1:3 cement mortar screed'],
                ],
                'issue_items' => [],
            ],
            // 3. Site A - Daily 8 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(8)->toDateString(),
                'status' => 'approved',
                'workforce' => 50,
                'pct' => 33.5,
                'completed' => 'Rebar placement for raft foundation bottom grid started in zone 1.',
                'in_progress' => 'Bar bending yard cutting and cranking 25mm TMT bars.',
                'summary' => 'Steel fixing crew mobilized 50 workers. Spacers and concrete chairs positioned.',
                'remarks' => 'Mill test certificates for 25mm rebar approved by QA engineer.',
                'work_items' => [
                    ['activity_name' => 'Raft Bottom Mat Rebar Tying', 'location_or_area' => 'Zone 1 Raft', 'planned_quantity' => '15000.000', 'completed_quantity' => '12000.000', 'unit' => 'kg', 'completion_percentage' => 80, 'remarks' => '25mm @ 150mm c/c both ways'],
                    ['activity_name' => 'Concrete Spacer Block Placement', 'location_or_area' => 'Zone 1 Raft', 'planned_quantity' => '400.000', 'completed_quantity' => '400.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => '75mm cover blocks fixed'],
                ],
                'issue_items' => [
                    ['title' => 'Chairs Supply Shortage', 'location_or_area' => 'Zone 1', 'impact_summary' => 'Shortage of heavy steel chairs for top mat', 'resolution_plan' => 'Fabricate 200 rebar chairs on site', 'is_resolved' => true],
                ],
            ],
            // 4. Site A - Daily 7 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(7)->toDateString(),
                'status' => 'approved',
                'workforce' => 52,
                'pct' => 34.8,
                'completed' => 'Zone 1 bottom rebar finished. Starter bars for 8 columns fixed and plumbed.',
                'in_progress' => 'Zone 2 bottom rebar tying and perimeter shuttering.',
                'summary' => 'Column starter bar alignment checked by total station. Plumb deviation under 3mm.',
                'remarks' => 'Ready-mix batching plant notified for upcoming raft pour booking.',
                'work_items' => [
                    ['activity_name' => 'Column Starter Bars (C1-C8)', 'location_or_area' => 'Zone 1', 'planned_quantity' => '8.000', 'completed_quantity' => '8.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'Lap lengths verified to BBS'],
                    ['activity_name' => 'Perimeter Shuttering', 'location_or_area' => 'Raft Edge Zone 1', 'planned_quantity' => '65.000', 'completed_quantity' => '65.000', 'unit' => 'm', 'completion_percentage' => 100, 'remarks' => 'Timber stop-end formwork with keyway'],
                ],
                'issue_items' => [],
            ],
            // 5. Site A - Daily 6 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(6)->toDateString(),
                'status' => 'approved',
                'workforce' => 54,
                'pct' => 36.0,
                'completed' => 'Zone 1 Raft casting completed: 280 cu.m C35 concrete poured continuously.',
                'in_progress' => 'Wet hessian curing and thermal monitoring of mass concrete.',
                'summary' => 'Mass concrete pour executed successfully in 11 hours with two boom pumps.',
                'remarks' => 'Peak core temperature 58°C, differential within 18°C allowable limit.',
                'work_items' => [
                    ['activity_name' => 'Zone 1 Raft Concrete Pour', 'location_or_area' => 'Raft Zone 1', 'planned_quantity' => '280.000', 'completed_quantity' => '280.000', 'unit' => 'cu.m', 'completion_percentage' => 100, 'remarks' => 'Slump 140mm, 24 test cubes sampled'],
                    ['activity_name' => 'Thermal Thermocouple Setup', 'location_or_area' => 'Raft Core', 'planned_quantity' => '6.000', 'completed_quantity' => '6.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'Sensors logged every 2 hours'],
                ],
                'issue_items' => [],
            ],
            // 6. Site A - Daily 5 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(5)->toDateString(),
                'status' => 'approved',
                'workforce' => 46,
                'pct' => 37.0,
                'completed' => 'Curing of Zone 1 raft maintained. Column shuttering erected for C1 to C4.',
                'in_progress' => 'Formwork bracing and tie rod tightening.',
                'summary' => 'Columns C1-C4 formwork checked for diagonal squareness and verticality.',
                'remarks' => 'De-shuttering oil applied on film-faced plywood faces.',
                'work_items' => [
                    ['activity_name' => 'Column Formwork C1-C4', 'location_or_area' => 'Basement B2', 'planned_quantity' => '4.000', 'completed_quantity' => '4.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'Film faced ply with steel stiffeners'],
                    ['activity_name' => 'Wet Hessian Curing', 'location_or_area' => 'Raft Zone 1', 'planned_quantity' => '320.000', 'completed_quantity' => '320.000', 'unit' => 'sq.m', 'completion_percentage' => 100, 'remarks' => 'Water sprinkled 4 times daily'],
                ],
                'issue_items' => [],
            ],
            // 7. Site A - Daily 4 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(4)->toDateString(),
                'status' => 'approved',
                'workforce' => 48,
                'pct' => 37.8,
                'completed' => 'Concreting of columns C1 to C4 completed (16 cu.m poured via crane bucket).',
                'in_progress' => 'Rebar tying for basement retaining wall east section.',
                'summary' => 'Smooth concrete pour with needle vibrators operated by experienced team.',
                'remarks' => 'No honeycombing observed upon stripping inspection window.',
                'work_items' => [
                    ['activity_name' => 'Columns C1-C4 Concreting', 'location_or_area' => 'Basement B2', 'planned_quantity' => '16.000', 'completed_quantity' => '16.000', 'unit' => 'cu.m', 'completion_percentage' => 100, 'remarks' => 'Compacted using high-cycle poker vibrator'],
                    ['activity_name' => 'Retaining Wall Rebar', 'location_or_area' => 'East Perimeter Wall', 'planned_quantity' => '4500.000', 'completed_quantity' => '3000.000', 'unit' => 'kg', 'completion_percentage' => 67, 'remarks' => 'Outer curtain 16mm @ 150mm'],
                ],
                'issue_items' => [],
            ],
            // 8. Site A - Daily 3 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(3)->toDateString(),
                'status' => 'approved',
                'workforce' => 50,
                'pct' => 38.2,
                'completed' => 'Basement B1 column C4-C9 rebar tying completed and inspected.',
                'in_progress' => 'Shuttering erection for podium slab west half.',
                'summary' => 'Rebar ties and lap lengths certified by structural consultant site representative.',
                'remarks' => 'Safety briefing held at 7:30 AM regarding working at height on staging.',
                'work_items' => [
                    ['activity_name' => 'Column Rebar C4-C9', 'location_or_area' => 'Basement B1', 'planned_quantity' => '6.000', 'completed_quantity' => '6.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'All ties double-looped with 20G wire'],
                    ['activity_name' => 'Podium Shuttering Staging', 'location_or_area' => 'West Half Podium', 'planned_quantity' => '250.000', 'completed_quantity' => '180.000', 'unit' => 'sq.m', 'completion_percentage' => 72, 'remarks' => 'Acrow props spaced at 900mm c/c'],
                ],
                'issue_items' => [],
            ],
            // 9. Site A - Daily 2 days ago (Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(2)->toDateString(),
                'status' => 'approved',
                'workforce' => 48,
                'pct' => 38.5,
                'completed' => 'Casting of Basement B1 column C4-C9 completed (42 cu.m concrete poured).',
                'in_progress' => 'Rebar tying for podium slab west half in progress. Scaffolding erection ongoing.',
                'summary' => 'Productive day shift with concrete pour achieved on time. Weather clear (31°C).',
                'remarks' => 'Concrete test cylinders sampled at 7-day and 28-day testing markers.',
                'work_items' => [
                    ['activity_name' => 'Column Concrete Pour (C4-C9)', 'location_or_area' => 'Basement B1', 'planned_quantity' => '42.000', 'completed_quantity' => '42.000', 'unit' => 'cu.m', 'completion_percentage' => 100, 'remarks' => 'Poured using Sany trailer pump'],
                    ['activity_name' => 'Podium Slab Shuttering', 'location_or_area' => 'Podium West Half', 'planned_quantity' => '250.000', 'completed_quantity' => '210.000', 'unit' => 'sq.m', 'completion_percentage' => 84, 'remarks' => 'Film-faced plywood panels fixed and leveled'],
                    ['activity_name' => 'Basement Drainage Trench Bench', 'location_or_area' => 'Basement B2 Perimeter', 'planned_quantity' => '35.000', 'completed_quantity' => '35.000', 'unit' => 'm', 'completion_percentage' => 100, 'remarks' => 'Mortar benching done to invert levels'],
                ],
                'issue_items' => [
                    ['title' => 'Transit Mixer Traffic Delay', 'location_or_area' => 'Access Gate', 'impact_summary' => '30 min delay due to Airport Road traffic', 'resolution_plan' => 'Reroute remaining mixers via express bypass', 'is_resolved' => true],
                ],
            ],
            // 10. Site A - Daily Yesterday (Under Review)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDay()->toDateString(),
                'status' => 'under_review',
                'workforce' => 52,
                'pct' => 39.8,
                'completed' => 'Stripping of column forms, curing initiated. Top reinforcement mesh placed for podium slab.',
                'in_progress' => 'Electrical conduit installation in slab bottom mesh. Plumbing sleeves positioning.',
                'summary' => 'Active day shift. Bar benders, carpenters, and MEP technicians coordinating slab penetration sleeves.',
                'remarks' => 'Under formal engineering review by Project Engineer.',
                'work_items' => [
                    ['activity_name' => 'Slab Rebar Top Mesh Placement', 'location_or_area' => 'Podium Slab', 'planned_quantity' => '3000.000', 'completed_quantity' => '2400.000', 'unit' => 'kg', 'completion_percentage' => 80, 'remarks' => '10mm rebar ties spaced at 150mm c/c'],
                    ['activity_name' => 'MEP Slab Conduits & Junction Boxes', 'location_or_area' => 'Podium West', 'planned_quantity' => '120.000', 'completed_quantity' => '95.000', 'unit' => 'm', 'completion_percentage' => 79, 'remarks' => 'PVC rigid conduits fixed with GI wire'],
                ],
                'issue_items' => [
                    ['title' => 'Stair Void Trimmer Bar Detail Query', 'location_or_area' => 'Stair Core A', 'impact_summary' => 'Opening requires 4 additional 16mm diagonal trimmer bars', 'resolution_plan' => 'RFI sent to structural consultant Engr. Karim', 'is_resolved' => false],
                ],
            ],
            // 11. Site A - Daily Today (Submitted)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->toDateString(),
                'status' => 'submitted',
                'workforce' => 50,
                'pct' => 40.2,
                'completed' => 'MEP conduit check completed. Cleaned formwork with high-pressure air blower.',
                'in_progress' => 'Pre-pour joint inspection by client consultant.',
                'summary' => 'All slab reinforcement and MEP penetrations locked down. Pour approval sought for tomorrow morning.',
                'remarks' => 'Submitted by site supervisor for management approval.',
                'work_items' => [
                    ['activity_name' => 'Pre-Pour Formwork Air Cleaning', 'location_or_area' => 'Podium Slab West', 'planned_quantity' => '400.000', 'completed_quantity' => '400.000', 'unit' => 'sq.m', 'completion_percentage' => 100, 'remarks' => 'Removed sawdust and wire offcuts'],
                    ['activity_name' => 'Cover Block & Chair Verification', 'location_or_area' => 'Podium Slab West', 'planned_quantity' => '500.000', 'completed_quantity' => '500.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'Cover maintained at 25mm top and bottom'],
                ],
                'issue_items' => [],
            ],
            // 12. Site A - Daily Tomorrow (Draft)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->addDay()->toDateString(),
                'status' => 'draft',
                'workforce' => 55,
                'pct' => 41.5,
                'completed' => 'Planned: Continuous 350 cu.m podium slab casting.',
                'in_progress' => 'Batching plant mobilization and concrete test equipment setup.',
                'summary' => 'Advance draft schedule for tomorrow: Major concrete pour operation.',
                'remarks' => 'Two concrete pumps scheduled for 6:00 AM kickoff.',
                'work_items' => [
                    ['activity_name' => 'Podium Slab Concrete Pour', 'location_or_area' => 'Podium Slab West', 'planned_quantity' => '350.000', 'completed_quantity' => '0.000', 'unit' => 'cu.m', 'completion_percentage' => 0, 'remarks' => 'Target rate 35 cu.m/hour'],
                ],
                'issue_items' => [],
            ],
            // 13. Site B - Daily 3 days ago (Approved)
            [
                'site' => $siteB,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(3)->toDateString(),
                'status' => 'approved',
                'workforce' => 38,
                'pct' => 22.0,
                'completed' => 'Mobilization of test pile rig and setup of reaction beam.',
                'in_progress' => 'Cast-in-situ bored piling TP-01 drilling.',
                'summary' => 'Deep foundation mobilization commenced at Sector 9 site.',
                'remarks' => 'Bentonite slurry testing facility calibrated.',
                'work_items' => [
                    ['activity_name' => 'Test Pile Rig Mobilization', 'location_or_area' => 'South Boundary', 'planned_quantity' => '1.000', 'completed_quantity' => '1.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'Rig hydraulic pressure tested'],
                    ['activity_name' => 'Bored Pile Drilling (TP-01)', 'location_or_area' => 'South Boundary', 'planned_quantity' => '45.000', 'completed_quantity' => '32.000', 'unit' => 'm', 'completion_percentage' => 71, 'remarks' => 'Depth reached 32m into dense sand'],
                ],
                'issue_items' => [],
            ],
            // 14. Site B - Daily Yesterday (Returned for revision)
            [
                'site' => $siteB,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDay()->toDateString(),
                'status' => 'returned',
                'workforce' => 36,
                'pct' => 22.8,
                'completed' => 'TP-01 tremie pipe concreting attempted.',
                'in_progress' => 'Tremie pipe flushing after minor slump stiffening.',
                'summary' => 'Bored pile concreting completed with 28 cu.m poured.',
                'remarks' => 'Returned by Project Manager: Slump test records and cylinder log sheets missing from submission.',
                'work_items' => [
                    ['activity_name' => 'TP-01 Concrete Tremie Pour', 'location_or_area' => 'South Boundary', 'planned_quantity' => '30.000', 'completed_quantity' => '28.000', 'unit' => 'cu.m', 'completion_percentage' => 93, 'remarks' => 'Tremie method used under bentonite'],
                ],
                'issue_items' => [
                    ['title' => 'Missing Slump & Cube Logs', 'location_or_area' => 'Testing Station', 'impact_summary' => 'Quality documentation incomplete for QA audit', 'resolution_plan' => 'Attach certified batch plant slips and cube tags', 'is_resolved' => false],
                ],
            ],
            // 15. Site A - Weekly Report (Week -2 Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Weekly->value,
                'date' => now()->subDays(10)->toDateString(),
                'period_start' => now()->subDays(16)->toDateString(),
                'period_end' => now()->subDays(10)->toDateString(),
                'status' => 'approved',
                'workforce' => 48,
                'pct' => 33.0,
                'summary' => 'Weekly achievement: Substructure raft foundation zone 1 rebar completed. Waterproofing signed off.',
                'remarks' => 'Mass concrete pour logistics finalized with ready-mix supplier.',
                'work_items' => [
                    ['activity_name' => 'Raft Substructure Zone 1 Steel', 'location_or_area' => 'Zone 1', 'planned_quantity' => '25.000', 'completed_quantity' => '25.000', 'unit' => 'ton', 'completion_percentage' => 100, 'remarks' => '100% tied and inspected'],
                    ['activity_name' => 'Basement Waterproofing SBS', 'location_or_area' => 'Basement B2', 'planned_quantity' => '450.000', 'completed_quantity' => '450.000', 'unit' => 'sq.m', 'completion_percentage' => 100, 'remarks' => 'Passed 48-hour flood test'],
                ],
                'issue_items' => [],
            ],
            // 16. Site A - Weekly Report (Week -1 Approved)
            [
                'site' => $siteA,
                'period_type' => ProgressReportPeriodType::Weekly->value,
                'date' => now()->subDays(3)->toDateString(),
                'period_start' => now()->subDays(9)->toDateString(),
                'period_end' => now()->subDays(3)->toDateString(),
                'status' => 'approved',
                'workforce' => 50,
                'pct' => 38.2,
                'summary' => 'Weekly achievement: All basement B1 structural columns completed (18/18). Podium slab formwork 75% erected.',
                'remarks' => 'Schedule variance is +1.2% ahead of master baseline schedule. Tower crane utilization 82%.',
                'work_items' => [
                    ['activity_name' => 'Basement B1 Columns', 'location_or_area' => 'Basement B1', 'planned_quantity' => '18.000', 'completed_quantity' => '18.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'All columns de-shuttered and curing'],
                    ['activity_name' => 'Podium Shuttering Staging', 'location_or_area' => 'Podium West', 'planned_quantity' => '800.000', 'completed_quantity' => '620.000', 'unit' => 'sq.m', 'completion_percentage' => 78, 'remarks' => 'Props and staging verified for pour load'],
                ],
                'issue_items' => [],
            ],
            // 17. Site B - Weekly Report (Week -1 Under Review)
            [
                'site' => $siteB,
                'period_type' => ProgressReportPeriodType::Weekly->value,
                'date' => now()->subDays(2)->toDateString(),
                'period_start' => now()->subDays(8)->toDateString(),
                'period_end' => now()->subDays(2)->toDateString(),
                'status' => 'under_review',
                'workforce' => 40,
                'pct' => 22.5,
                'summary' => 'Weekly achievement: 12 bored piles installed out of 60 planned. Bentonite recirculation unit commissioned.',
                'remarks' => 'Piling production rate on track for 2 piles per day.',
                'work_items' => [
                    ['activity_name' => 'Bored Pile Installation (600mm dia)', 'location_or_area' => 'Sector 9 Site', 'planned_quantity' => '12.000', 'completed_quantity' => '12.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'Depth 36m below ground level'],
                ],
                'issue_items' => [],
            ],
            // 18. Site GLS - Daily (Approved)
            [
                'site' => $siteGls,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDays(2)->toDateString(),
                'status' => 'approved',
                'workforce' => 35,
                'pct' => 15.0,
                'completed' => 'Guide wall casting for secant piling completed along Road 71 frontage.',
                'in_progress' => 'Excavation of bentonite slurry trench in progress.',
                'summary' => 'Gulshan site substructure guide wall alignment verified. High precision laser measurement.',
                'remarks' => 'No disruption to adjacent utility services.',
                'work_items' => [
                    ['activity_name' => 'Secant Pile Guide Wall Concrete', 'location_or_area' => 'North Frontage', 'planned_quantity' => '40.000', 'completed_quantity' => '40.000', 'unit' => 'm', 'completion_percentage' => 100, 'remarks' => '1.2m deep reinforced concrete guide trough'],
                ],
                'issue_items' => [],
            ],
            // 19. Site EPZ - Daily (Approved)
            [
                'site' => $siteEpz,
                'period_type' => ProgressReportPeriodType::Daily->value,
                'date' => now()->subDay()->toDateString(),
                'status' => 'approved',
                'workforce' => 42,
                'pct' => 28.0,
                'completed' => 'PEB foundation pedestal anchor bolt templates cast and surveyed.',
                'in_progress' => 'Steel column base plate setting out.',
                'summary' => 'Anchor bolts coordinates checked by total station. Placed within +/- 2mm tolerance.',
                'remarks' => 'Ready for steel column erection crane mobilization.',
                'work_items' => [
                    ['activity_name' => 'Anchor Bolt Pedestal Casting', 'location_or_area' => 'Bay A Grid 1-12', 'planned_quantity' => '24.000', 'completed_quantity' => '24.000', 'unit' => 'pc', 'completion_percentage' => 100, 'remarks' => 'High tensile grade 8.8 bolts embedded in C35 concrete'],
                ],
                'issue_items' => [],
            ],
        ];

        foreach ($reportsConfig as $cfg) {
            $payload = [
                'site_id' => $cfg['site']->id,
                'period_type' => $cfg['period_type'],
                'report_date' => $cfg['date'],
                'period_start' => $cfg['period_start'] ?? null,
                'period_end' => $cfg['period_end'] ?? null,
                'supervisor_user_id' => $supervisor->id,
                'supervisor_employee_id' => $supervisorEmp?->id,
                'workforce_count' => $cfg['workforce'],
                'progress_percentage' => $cfg['pct'],
                'work_completed' => $cfg['completed'] ?? null,
                'work_in_progress' => $cfg['in_progress'] ?? null,
                'summary' => $cfg['summary'],
                'remarks' => $cfg['remarks'],
                'work_items' => $cfg['work_items'],
                'issue_items' => $cfg['issue_items'],
            ];

            $report = $service->createDraft($payload, $supervisor->id);

            if ($cfg['status'] === 'draft') {
                continue;
            }

            $report = $service->submit($report, $supervisor->id);

            if ($cfg['status'] === 'submitted') {
                continue;
            }

            $report = $service->startReview($report, $siteManager->id);

            if ($cfg['status'] === 'under_review') {
                continue;
            }

            if ($cfg['status'] === 'returned') {
                $service->returnForRevision($report, 'Please attach missing batching plant weight tickets and slump inspection logs before resubmission.', $siteManager->id);
                continue;
            }

            if ($cfg['status'] === 'approved') {
                $service->approve($report, 'Inspected field works, test specimens verified. Approved.', $siteManager->id);
            }
        }

        $this->command?->info('✅ Progress reports (17 reports) seeded across multiple sites and statuses.');
    }
}
