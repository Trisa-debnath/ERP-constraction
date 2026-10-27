<?php

use App\Enums\ConstructionRole;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\DemoModeMiddleware;
use App\Models\LabourAttendance;
use App\Models\Labourer;
use App\Models\Project;
use App\Models\Role;
use App\Models\Site;
use App\Models\User;
use App\Modules\Labour\Exports\LabourWeeklyPayrollExport;
use App\Modules\Labour\Services\WeeklyPayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckPermission::class, DemoModeMiddleware::class]);
});

function makeExportPayroll(): array
{
    $actor = User::factory()->create();
    Role::query()->firstOrCreate(['name' => ConstructionRole::SuperAdministrator->value, 'guard_name' => 'web']);
    $actor->assignRole(ConstructionRole::SuperAdministrator->value);

    $project = Project::query()->create([
        'project_code' => 'EX-'.Str::upper(Str::random(4)),
        'project_name' => 'Export Project',
        'project_description' => 'x',
        'created_by' => $actor->id,
    ]);
    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'EX-S-'.Str::upper(Str::random(4)),
        'site_name' => 'Export Site',
        'site_address' => 'Nairobi',
        'created_by' => $actor->id,
    ]);
    $labourer = Labourer::create(['labour_code' => 'EX1', 'name' => 'Export Worker', 'id_no' => '9988', 'kra_pin' => 'KRAEX1', 'skill_type' => 'skilled', 'daily_rate' => 1200, 'assigned_site_id' => $site->id, 'status' => 'active']);
    LabourAttendance::create(['labour_id' => $labourer->id, 'site_id' => $site->id, 'work_date' => '2026-01-05', 'present' => true, 'day_value' => 1, 'recorded_by' => $actor->id]);
    LabourAttendance::create(['labour_id' => $labourer->id, 'site_id' => $site->id, 'work_date' => '2026-01-06', 'present' => true, 'day_value' => 1, 'recorded_by' => $actor->id]);

    $payroll = app(WeeklyPayrollService::class)->generate($site->id, Carbon::parse('2026-01-03'), Carbon::parse('2026-01-09'), $actor);

    return [$payroll, $actor];
}

it('builds export headings and rows from the central column map', function () {
    [$payroll] = makeExportPayroll();
    $payroll->load('lines.labourer');

    $export = new LabourWeeklyPayrollExport($payroll);

    expect($export->headings())->toBe(['Labour Code', 'Name', 'ID No', 'KRA PIN', 'Days Present', 'Daily Rate', 'Gross Wage']);

    $rows = $export->array();
    expect($rows)->toHaveCount(2); // one worker + total row

    $workerRow = $rows[0];
    expect($workerRow[0])->toBe('EX1');
    expect($workerRow[3])->toBe('KRAEX1');
    expect($workerRow[4])->toBe('2.00');       // days present
    expect($workerRow[6])->toBe('2400.00');    // 2 x 1200

    $totalRow = $rows[1];
    expect($totalRow[5])->toBe('TOTAL');
    expect($totalRow[6])->toBe('2400.00');
});

it('downloads a CSV export from the controller', function () {
    Excel::fake();
    [$payroll, $actor] = makeExportPayroll();

    $this->actingAs($actor)
        ->get(route('admin.labour.payrolls.export', ['payroll' => $payroll, 'format' => 'csv']))
        ->assertOk();

    Excel::assertDownloaded($payroll->payroll_number.'.csv');
});
