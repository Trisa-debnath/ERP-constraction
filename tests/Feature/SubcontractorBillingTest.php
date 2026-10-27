<?php

use App\Enums\PaymentCertificateStatus;
use App\Models\Project;
use App\Models\Site;
use App\Models\Subcontractor;
use App\Models\SubcontractorContract;
use App\Models\SubcontractorRetentionLedger;
use App\Models\User;
use App\Modules\Subcontractors\Services\PaymentCertificateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function makeBillingContract(bool $vatRegistered = false, float $advance = 0): array
{
    $actor = User::factory()->create();

    $project = Project::query()->create([
        'project_code' => 'BILL-'.Str::upper(Str::random(4)),
        'project_name' => 'Billing Project',
        'project_description' => 'x',
        'created_by' => $actor->id,
    ]);
    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'BILL-S-'.Str::upper(Str::random(4)),
        'site_name' => 'Billing Site',
        'site_address' => 'Nairobi',
        'created_by' => $actor->id,
    ]);
    $subcontractor = Subcontractor::create([
        'subcontractor_code' => 'BILL-SC-'.Str::upper(Str::random(4)),
        'name' => 'Billing Contractor',
        'type' => 'company',
        'is_vat_registered' => $vatRegistered,
        'status' => 'active',
    ]);
    $contract = SubcontractorContract::create([
        'contract_number' => 'SCT-'.Str::upper(Str::random(6)),
        'subcontractor_id' => $subcontractor->id,
        'site_id' => $site->id,
        'title' => 'Works',
        'contract_value' => 1000000,
        'retention_percent' => 10,
        'withholding_percent' => 3,
        'advance_amount' => $advance,
        'end_date' => '2026-06-30',
        'retention_release_date' => '2026-09-28',
        'status' => 'active',
        'created_by' => $actor->id,
    ]);

    return [$contract->fresh('subcontractor'), $actor];
}

it('computes the IPC breakdown correctly for the first certificate', function () {
    [$contract, $actor] = makeBillingContract(vatRegistered: false, advance: 100000);
    $service = app(PaymentCertificateService::class);

    $certificate = $service->create($contract, [
        'work_done_percent' => 30,
        'advance_recovery' => 50000,
    ], $actor);

    expect((float) $certificate->gross_work_value)->toBe(300000.0);   // 30% of 1,000,000
    expect((float) $certificate->retention_amount)->toBe(30000.0);    // 10% of 300,000
    expect((float) $certificate->advance_recovery)->toBe(50000.0);
    expect((float) $certificate->amount_before_tax)->toBe(220000.0);  // 300k - 30k - 50k
    expect((float) $certificate->withholding_amount)->toBe(6600.0);   // 3% of 220,000
    expect((float) $certificate->net_payable)->toBe(213400.0);        // 220k - 6.6k
    expect((float) $certificate->vat_amount)->toBe(0.0);              // not VAT registered
});

it('nets out previous work value and previous payments on the second certificate', function () {
    [$contract, $actor] = makeBillingContract(advance: 0);
    $service = app(PaymentCertificateService::class);

    $first = $service->create($contract, ['work_done_percent' => 30, 'advance_recovery' => 0], $actor);
    expect((float) $first->net_payable)->toBe(261900.0); // (300k - 30k) - 3% = 270k - 8100

    $second = $service->create($contract->fresh('subcontractor'), ['work_done_percent' => 50, 'advance_recovery' => 0], $actor);

    expect((float) $second->previous_percent)->toBe(30.0);
    expect((float) $second->gross_work_value)->toBe(200000.0);        // (50%-30%) of 1,000,000
    expect((float) $second->retention_amount)->toBe(20000.0);
    expect((float) $second->net_payable)->toBe(174600.0);            // 180k - 3%
    expect((float) $second->previous_payments)->toBe(261900.0);      // first cert net
});

it('creates a retention ledger entry when a certificate is approved', function () {
    [$contract, $actor] = makeBillingContract(advance: 0);
    $service = app(PaymentCertificateService::class);

    $certificate = $service->create($contract, ['work_done_percent' => 30, 'advance_recovery' => 0], $actor);
    $service->submit($certificate);
    $service->approve($certificate->fresh(), $actor);

    $ledger = SubcontractorRetentionLedger::where('certificate_id', $certificate->id)->first();
    expect($ledger)->not->toBeNull();
    expect((float) $ledger->amount)->toBe(30000.0);
    expect($ledger->status)->toBe('held');
    expect($ledger->release_due_date->toDateString())->toBe('2026-09-28');
    expect($certificate->fresh()->status)->toBe(PaymentCertificateStatus::Approved);
});

it('records VAT when the subcontractor is VAT registered', function () {
    [$contract, $actor] = makeBillingContract(vatRegistered: true, advance: 0);
    $service = app(PaymentCertificateService::class);

    $certificate = $service->create($contract, ['work_done_percent' => 10, 'advance_recovery' => 0], $actor);

    // amount_before_tax = 100,000 - 10,000 = 90,000 ; VAT 16% = 14,400
    expect((float) $certificate->amount_before_tax)->toBe(90000.0);
    expect((float) $certificate->vat_amount)->toBe(14400.0);
});

it('rejects an advance recovery greater than the outstanding advance', function () {
    [$contract, $actor] = makeBillingContract(advance: 20000);
    $service = app(PaymentCertificateService::class);

    $service->create($contract, ['work_done_percent' => 30, 'advance_recovery' => 30000], $actor);
})->throws(Illuminate\Validation\ValidationException::class);
