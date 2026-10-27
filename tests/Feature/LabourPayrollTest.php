<?php

use App\Enums\PayrollStatus;
use App\Models\LabourAttendance;
use App\Models\Labourer;
use App\Models\Project;
use App\Models\Site;
use App\Models\User;
use App\Modules\Labour\Services\WeeklyPayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function makePayrollSetup(): array
{
    $actor = User::factory()->create();
    $project = Project::query()->create([
        'project_code' => 'LP-'.Str::upper(Str::random(4)),
        'project_name' => 'LP Project',
        'project_description' => 'x',
        'created_by' => $actor->id,
    ]);
    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'LP-S-'.Str::upper(Str::random(4)),
        'site_name' => 'LP Site',
        'site_address' => 'Nairobi',
        'created_by' => $actor->id,
    ]);

    return [$site, $actor];
}

it('resolves a Saturday to Friday week for any date in the week', function () {
    $service = app(WeeklyPayrollService::class);

    // 2026-01-07 is a Wednesday -> its week is Sat 2026-01-03 to Fri 2026-01-09.
    [$start, $end] = $service->weekBounds(Carbon::parse('2026-01-07'));

    expect($start->toDateString())->toBe('2026-01-03');
    expect($start->dayName)->toBe('Saturday');
    expect($end->toDateString())->toBe('2026-01-09');
    expect($end->dayName)->toBe('Friday');
});

it('generates a weekly payroll with wage = days present x daily rate', function () {
    [$site, $actor] = makePayrollSetup();
    $service = app(WeeklyPayrollService::class);

    $skilled = Labourer::create(['labour_code' => 'L1', 'name' => 'Skilled A', 'skill_type' => 'skilled', 'daily_rate' => 1500, 'assigned_site_id' => $site->id, 'status' => 'active']);
    $unskilled = Labourer::create(['labour_code' => 'L2', 'name' => 'Unskilled B', 'skill_type' => 'unskilled', 'daily_rate' => 800, 'assigned_site_id' => $site->id, 'status' => 'active']);

    // Week Sat 2026-01-03 .. Fri 2026-01-09. Skilled present 5 days, unskilled 3 days + one half-day.
    foreach (['2026-01-03', '2026-01-05', '2026-01-06', '2026-01-07', '2026-01-08'] as $d) {
        LabourAttendance::create(['labour_id' => $skilled->id, 'site_id' => $site->id, 'work_date' => $d, 'present' => true, 'day_value' => 1, 'recorded_by' => $actor->id]);
    }
    foreach (['2026-01-05', '2026-01-06', '2026-01-07'] as $d) {
        LabourAttendance::create(['labour_id' => $unskilled->id, 'site_id' => $site->id, 'work_date' => $d, 'present' => true, 'day_value' => 1, 'recorded_by' => $actor->id]);
    }
    LabourAttendance::create(['labour_id' => $unskilled->id, 'site_id' => $site->id, 'work_date' => '2026-01-08', 'present' => true, 'day_value' => 0.5, 'recorded_by' => $actor->id]);

    $payroll = $service->generate($site->id, Carbon::parse('2026-01-03'), Carbon::parse('2026-01-09'), $actor);

    expect($payroll->week_start->toDateString())->toBe('2026-01-03');
    expect($payroll->week_end->toDateString())->toBe('2026-01-09');
    expect($payroll->status)->toBe(PayrollStatus::Generated);
    expect($payroll->lines)->toHaveCount(2);

    $skilledLine = $payroll->lines->firstWhere('labour_id', $skilled->id);
    expect((float) $skilledLine->days_present)->toBe(5.0);
    expect((float) $skilledLine->gross_wage)->toBe(7500.0); // 5 x 1500

    $unskilledLine = $payroll->lines->firstWhere('labour_id', $unskilled->id);
    expect((float) $unskilledLine->days_present)->toBe(3.5);
    expect((float) $unskilledLine->gross_wage)->toBe(2800.0); // 3.5 x 800

    expect((float) $payroll->total_amount)->toBe(10300.0); // 7500 + 2800
});

it('finalizes a payroll and blocks regeneration afterwards', function () {
    [$site, $actor] = makePayrollSetup();
    $service = app(WeeklyPayrollService::class);

    $l = Labourer::create(['labour_code' => 'L9', 'name' => 'C', 'skill_type' => 'skilled', 'daily_rate' => 1000, 'assigned_site_id' => $site->id, 'status' => 'active']);
    LabourAttendance::create(['labour_id' => $l->id, 'site_id' => $site->id, 'work_date' => '2026-01-05', 'present' => true, 'day_value' => 1, 'recorded_by' => $actor->id]);

    $payroll = $service->generate($site->id, Carbon::parse('2026-01-03'), Carbon::parse('2026-01-09'), $actor);
    $service->finalize($payroll);

    expect($payroll->fresh()->status)->toBe(PayrollStatus::Finalized);

    $service->generate($site->id, Carbon::parse('2026-01-03'), Carbon::parse('2026-01-09'), $actor);
})->throws(Illuminate\Validation\ValidationException::class);
