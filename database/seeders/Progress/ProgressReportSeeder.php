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
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first() ?? Site::query()->first();
        $admin = User::query()->where('email', 'admin@capitalicon.test')->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;
        $supervisor = User::query()->where('email', 'salma.begum@capitalicon.test')->first() ?? $admin;
        $supervisorEmployee = Employee::query()->where('employee_number', 'EMP-0007')->first();

        if (! $site || ! $supervisor) {
            $this->command?->warn('ProgressReportSeeder skipped — site or supervisor not found.');

            return;
        }

        if (ProgressReport::query()->exists()) {
            return;
        }

        $service = app(ProgressReportService::class);

        // -------------------------------------------------------------
        // 1. Approved Daily Site Diary (Yesterday)
        // -------------------------------------------------------------
        $dailyApproved = $service->createDraft([
            'site_id' => $site->id,
            'period_type' => ProgressReportPeriodType::Daily->value,
            'report_date' => now()->subDay()->toDateString(),
            'supervisor_user_id' => $supervisor->id,
            'supervisor_employee_id' => $supervisorEmployee?->id,
            'work_completed' => 'Casting of Basement B1 column C4-C9 completed (42 cu.m concrete poured). Shuttering erected for grid D beam.',
            'work_in_progress' => 'Rebar tying for podium slab west half in progress. Scaffolding erection ongoing for north perimeter facade.',
            'workforce_count' => 48,
            'progress_percentage' => 38.5,
            'summary' => 'Productive day shift with concrete pour achieved on time. Weather clear and favorable (31°C). Zero safety incidents recorded.',
            'issues' => 'Minor transit mixer delay resolved with alternative route.',
            'remarks' => 'Concrete test cylinders sampled at 7-day and 28-day testing markers.',
            'work_items' => [
                [
                    'activity_name' => 'Column Concrete Pour (Grid C4-C9)',
                    'planned_quantity' => '42.000',
                    'actual_quantity' => '42.000',
                    'unit' => 'cu.m',
                    'status' => 'completed',
                    'remarks' => 'Poured using Sany trailer pump without cold joints.',
                ],
                [
                    'activity_name' => 'Podium Slab Shuttering & Staging',
                    'planned_quantity' => '250.000',
                    'actual_quantity' => '210.000',
                    'unit' => 'sq.m',
                    'status' => 'in_progress',
                    'remarks' => 'Film-faced plywood panels fixed and leveled with total station.',
                ],
                [
                    'activity_name' => 'Basement Drainage Trench Bench',
                    'planned_quantity' => '35.000',
                    'actual_quantity' => '35.000',
                    'unit' => 'm',
                    'status' => 'completed',
                    'remarks' => 'Mortar benching done to invert levels.',
                ],
            ],
            'issue_items' => [
                [
                    'title' => 'Transit Mixer Traffic Delay at Airport Road',
                    'issue_type' => 'logistics',
                    'severity' => 'low',
                    'description' => 'First transit mixer delayed by 30 minutes; slump tested at 120mm upon arrival and accepted.',
                    'status' => 'resolved',
                    'action_taken' => 'Remaining mixers rerouted via express bypass road.',
                ],
            ],
        ], $supervisor->id);

        $dailyApproved = $service->submit($dailyApproved, $supervisor->id);
        $dailyApproved = $service->startReview($dailyApproved, $siteManager->id);
        $service->approve($dailyApproved, 'Inspected field pour and verified cube records. Approved.', $siteManager->id);

        // -------------------------------------------------------------
        // 2. Under Review Daily Report (Today)
        // -------------------------------------------------------------
        $dailyUnderReview = $service->createDraft([
            'site_id' => $site->id,
            'period_type' => ProgressReportPeriodType::Daily->value,
            'report_date' => now()->toDateString(),
            'supervisor_user_id' => $supervisor->id,
            'supervisor_employee_id' => $supervisorEmployee?->id,
            'work_completed' => 'Stripping of column forms, curing initiated with wet hessian cloth. Top reinforcement mesh placed for podium slab.',
            'work_in_progress' => 'Electrical conduit installation in slab bottom mesh. Plumbing sleeves positioning.',
            'workforce_count' => 52,
            'progress_percentage' => 39.8,
            'summary' => 'Active morning shift. Bar benders, carpenters, and MEP technicians coordinating slab penetration sleeves.',
            'issues' => 'Waiting for structural engineer confirmation on extra trimmer rebar around stair opening.',
            'remarks' => 'Submitted for review at 5:30 PM shift change.',
            'work_items' => [
                [
                    'activity_name' => 'Slab Rebar Top Mesh Placement',
                    'planned_quantity' => '3000.000',
                    'actual_quantity' => '2400.000',
                    'unit' => 'kg',
                    'status' => 'in_progress',
                    'remarks' => '10mm rebar ties spaced at 150mm c/c.',
                ],
                [
                    'activity_name' => 'MEP Slab Conduits & Junction Boxes',
                    'planned_quantity' => '120.000',
                    'actual_quantity' => '95.000',
                    'unit' => 'm',
                    'status' => 'in_progress',
                    'remarks' => 'PVC rigid conduits fixed with GI binding wire.',
                ],
            ],
            'issue_items' => [
                [
                    'title' => 'Stair Void Trimmer Bar Detail Query',
                    'issue_type' => 'engineering',
                    'severity' => 'medium',
                    'description' => 'Opening dimensions require 4 additional 16mm diagonal trimmer bars as per code.',
                    'status' => 'open',
                    'action_taken' => 'RFI sent to structural consultant Engr. Karim.',
                ],
            ],
        ], $supervisor->id);

        $dailyUnderReview = $service->submit($dailyUnderReview, $supervisor->id);
        $service->startReview($dailyUnderReview, $siteManager->id);

        // -------------------------------------------------------------
        // 3. Approved Weekly Progress Report (Past Week)
        // -------------------------------------------------------------
        $weeklyApproved = $service->createDraft([
            'site_id' => $site->id,
            'period_type' => ProgressReportPeriodType::Weekly->value,
            'report_date' => now()->subDays(3)->toDateString(),
            'period_start' => now()->subDays(9)->toDateString(),
            'period_end' => now()->subDays(3)->toDateString(),
            'supervisor_user_id' => $supervisor->id,
            'supervisor_employee_id' => $supervisorEmployee?->id,
            'summary' => 'Weekly achievement: All basement B1 structural columns completed (18 out of 18). Podium slab formwork 75% erected. Cumulative site progress stands at 38.2% vs planned 37.0%.',
            'workforce_count' => 50,
            'progress_percentage' => 38.2,
            'key_achievements' => '1. Basement column concrete milestone achieved ahead of monsoon onset. 2. Heavy shoring inspected by third-party safety auditor with zero non-conformances.',
            'next_week_plan' => '1. Complete podium slab shuttering and rebar tying. 2. Pre-pour inspection by client consultant. 3. Continuous 350 cu.m podium slab concrete pour.',
            'completion_analysis' => 'Site schedule variance is +1.2% ahead of master baseline schedule.',
            'resource_utilization' => 'Tower crane utilization 82%, Concrete pump utilization 64%, Excavator standby.',
            'milestones' => 'Milestone MS-03: Basement Substructure Frame - Achieved on schedule.',
            'risks' => 'Monsoon rain forecasts next week; temporary drainage pumping station tested and on 24-hour standby.',
            'remarks' => 'Weekly client coordination meeting held on Thursday.',
            'work_items' => [
                [
                    'activity_name' => 'Basement B1 Columns (18 units)',
                    'planned_quantity' => '18.000',
                    'actual_quantity' => '18.000',
                    'unit' => 'pc',
                    'status' => 'completed',
                    'remarks' => '100% columns cast and de-shuttered.',
                ],
                [
                    'activity_name' => 'Podium Shuttering Staging',
                    'planned_quantity' => '800.000',
                    'actual_quantity' => '620.000',
                    'unit' => 'sq.m',
                    'status' => 'in_progress',
                    'remarks' => 'Props and staging verified for pour load.',
                ],
            ],
            'issue_items' => [],
        ], $supervisor->id);

        $weeklyApproved = $service->submit($weeklyApproved, $supervisor->id);
        $weeklyApproved = $service->startReview($weeklyApproved, $siteManager->id);
        $service->approve($weeklyApproved, 'Comprehensive weekly progress verified against site diary logs. Approved for management dashboard.', $siteManager->id);

        // -------------------------------------------------------------
        // 4. Draft Daily Report
        // -------------------------------------------------------------
        $service->createDraft([
            'site_id' => $site->id,
            'period_type' => ProgressReportPeriodType::Daily->value,
            'report_date' => now()->addDay()->toDateString(),
            'supervisor_user_id' => $supervisor->id,
            'supervisor_employee_id' => $supervisorEmployee?->id,
            'summary' => 'Advance draft schedule for tomorrow: Electrical inspection and final slab steel wash-down before pour sign-off.',
            'workforce_count' => 46,
            'progress_percentage' => 40.5,
            'work_items' => [
                [
                    'activity_name' => 'Pre-pour Air Blower Steel Clean',
                    'planned_quantity' => '400.000',
                    'actual_quantity' => '0.000',
                    'unit' => 'sq.m',
                    'status' => 'pending',
                    'remarks' => 'Remove sawdust and wire offcuts.',
                ],
            ],
        ], $supervisor->id);

        $this->command?->info('✅ Progress reports seeded.');
    }
}
