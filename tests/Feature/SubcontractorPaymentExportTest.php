<?php

use App\Enums\ConstructionRole;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\DemoModeMiddleware;
use App\Models\Project;
use App\Models\Role;
use App\Models\Site;
use App\Models\Subcontractor;
use App\Models\SubcontractorContract;
use App\Models\User;
use App\Modules\Subcontractors\Exports\SubcontractorPaymentExport;
use App\Modules\Subcontractors\Services\PaymentCertificateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckPermission::class, DemoModeMiddleware::class]);
});

function makePaymentExportData(): array
{
    $actor = User::factory()->create();
    Role::query()->firstOrCreate(['name' => ConstructionRole::SuperAdministrator->value, 'guard_name' => 'web']);
    $actor->assignRole(ConstructionRole::SuperAdministrator->value);

    $project = Project::query()->create(['project_code' => 'PE-'.Str::upper(Str::random(4)), 'project_name' => 'PE', 'project_description' => 'x', 'created_by' => $actor->id]);
    $site = Site::query()->create(['project_id' => $project->id, 'site_code' => 'PE-S-'.Str::upper(Str::random(4)), 'site_name' => 'PE Site', 'site_address' => 'NBO', 'created_by' => $actor->id]);
    $sub = Subcontractor::create(['subcontractor_code' => 'PE-SC-'.Str::upper(Str::random(4)), 'name' => 'Payee Ltd', 'type' => 'company', 'kra_pin' => 'KRAPE1', 'id_passport_no' => 'CO-1', 'is_vat_registered' => false, 'status' => 'active']);
    $contract = SubcontractorContract::create([
        'contract_number' => 'SCT-'.Str::upper(Str::random(6)), 'subcontractor_id' => $sub->id, 'site_id' => $site->id,
        'title' => 'Works', 'contract_value' => 1000000, 'retention_percent' => 10, 'withholding_percent' => 3,
        'advance_amount' => 0, 'end_date' => '2026-06-30', 'retention_release_date' => '2026-09-28', 'status' => 'active', 'created_by' => $actor->id,
    ]);

    $service = app(PaymentCertificateService::class);
    $cert = $service->create($contract->fresh('subcontractor'), ['work_done_percent' => 30, 'advance_recovery' => 0], $actor);
    $service->submit($cert);
    $service->approve($cert->fresh(), $actor);

    return [$cert->fresh(), $actor];
}

it('builds subcontractor payment export from the central column map', function () {
    [$cert] = makePaymentExportData();

    $export = new SubcontractorPaymentExport(collect([$cert->load('contract.subcontractor')]));

    expect($export->headings())->toBe([
        'Payee Name', 'KRA PIN', 'ID / Passport No', 'Certificate No', 'Contract No',
        'Period', 'Amount Before Tax', 'Withholding (3%)', 'VAT', 'Net Payable',
    ]);

    $rows = $export->array();
    expect($rows)->toHaveCount(2); // one cert + total

    $row = $rows[0];
    expect($row[0])->toBe('Payee Ltd');
    expect($row[1])->toBe('KRAPE1');
    expect($row[9])->toBe('261900.00'); // net payable (270k - 3%)

    expect($rows[1][8])->toBe('TOTAL');
    expect($rows[1][9])->toBe('261900.00');
});

it('downloads a subcontractor payment CSV from the controller', function () {
    Excel::fake();
    [, $actor] = makePaymentExportData();

    $this->actingAs($actor)
        ->get(route('admin.subcontractors.certificates.export', ['format' => 'csv']))
        ->assertOk();

    Excel::assertDownloaded('subcontractor-payments.csv');
});
