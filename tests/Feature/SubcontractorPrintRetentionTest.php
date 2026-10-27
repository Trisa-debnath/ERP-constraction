<?php

use App\Models\PrintableDocument;
use App\Models\Project;
use App\Models\Site;
use App\Models\Subcontractor;
use App\Models\SubcontractorContract;
use App\Models\SubcontractorRetentionLedger;
use App\Models\User;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Modules\Subcontractors\Services\PaymentCertificateService;
use App\Modules\Subcontractors\Services\RetentionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function makePrintContract(string $retentionRelease = '2026-06-30'): array
{
    $actor = User::factory()->create();
    $project = Project::query()->create([
        'project_code' => 'PR-'.Str::upper(Str::random(4)),
        'project_name' => 'Print Project',
        'project_description' => 'x',
        'created_by' => $actor->id,
    ]);
    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'PR-S-'.Str::upper(Str::random(4)),
        'site_name' => 'Print Site',
        'site_address' => 'Nairobi',
        'created_by' => $actor->id,
    ]);
    $subcontractor = Subcontractor::create([
        'subcontractor_code' => 'PR-SC-'.Str::upper(Str::random(4)),
        'name' => 'Print Contractor',
        'type' => 'company',
        'kra_pin' => 'A999888777Z',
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
        'advance_amount' => 0,
        'end_date' => '2026-03-31',
        'retention_release_date' => $retentionRelease,
        'status' => 'active',
        'created_by' => $actor->id,
    ]);

    return [$contract->fresh('subcontractor'), $actor];
}

it('releases retention whose release-due date has passed', function () {
    [$contract, $actor] = makePrintContract(retentionRelease: '2026-06-30');
    $service = app(PaymentCertificateService::class);

    $certificate = $service->create($contract, ['work_done_percent' => 40, 'advance_recovery' => 0], $actor);
    $service->submit($certificate);
    $service->approve($certificate->fresh(), $actor);

    // Held entry exists.
    expect(SubcontractorRetentionLedger::where('status', 'held')->count())->toBe(1);

    // As of a date before the due date -> nothing releases.
    $releasedEarly = app(RetentionService::class)->releaseDue(Carbon::parse('2026-05-01'));
    expect($releasedEarly)->toBe(0);

    // As of a date after the due date -> it releases.
    $released = app(RetentionService::class)->releaseDue(Carbon::parse('2026-07-01'));
    expect($released)->toBe(1);

    $ledger = SubcontractorRetentionLedger::first();
    expect($ledger->status)->toBe('released');
    expect($ledger->released_at)->not->toBeNull();
});

it('generates a printable payment certificate PDF with the correct snapshot', function () {
    Storage::fake('private');

    [$contract, $actor] = makePrintContract();
    $service = app(PaymentCertificateService::class);

    $certificate = $service->create($contract, ['work_done_percent' => 40, 'advance_recovery' => 0], $actor);
    $service->submit($certificate);
    $service->approve($certificate->fresh(), $actor);

    $document = app(PrintableDocumentService::class)->generate($certificate->fresh(), 'subcontractor_certificate', $actor);

    expect($document)->toBeInstanceOf(PrintableDocument::class);
    expect($document->document_number)->toBe($certificate->certificate_number);
    expect($document->template_code)->toBe('subcontractor_certificate');
    Storage::disk($document->generated_file_disk)->assertExists($document->generated_file_path);
});
