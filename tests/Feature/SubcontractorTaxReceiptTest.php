<?php

use App\Models\PrintableDocument;
use App\Models\Project;
use App\Models\Site;
use App\Models\Subcontractor;
use App\Models\SubcontractorContract;
use App\Models\User;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Modules\Subcontractors\Services\PaymentCertificateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function makeVatCertificate(): array
{
    $actor = User::factory()->create();
    $project = Project::query()->create([
        'project_code' => 'VAT-'.Str::upper(Str::random(4)),
        'project_name' => 'VAT Project',
        'project_description' => 'x',
        'created_by' => $actor->id,
    ]);
    $site = Site::query()->create([
        'project_id' => $project->id,
        'site_code' => 'VAT-S-'.Str::upper(Str::random(4)),
        'site_name' => 'VAT Site',
        'site_address' => 'Nairobi',
        'created_by' => $actor->id,
    ]);
    $subcontractor = Subcontractor::create([
        'subcontractor_code' => 'VAT-SC-'.Str::upper(Str::random(4)),
        'name' => 'VAT Contractor',
        'type' => 'company',
        'kra_pin' => 'PVAT12345Z',
        'is_vat_registered' => true,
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
        'retention_release_date' => '2026-06-29',
        'status' => 'active',
        'created_by' => $actor->id,
    ]);

    $service = app(PaymentCertificateService::class);
    $certificate = $service->create($contract->fresh('subcontractor'), ['work_done_percent' => 10, 'advance_recovery' => 0], $actor);
    $service->submit($certificate);
    $service->approve($certificate->fresh(), $actor);

    return [$certificate->fresh(), $actor];
}

it('generates a tax receipt document with VAT in the snapshot', function () {
    Storage::fake('private');
    [$certificate, $actor] = makeVatCertificate();

    // amount_before_tax = 100,000 - 10,000 = 90,000 ; VAT 16% = 14,400
    expect((float) $certificate->vat_amount)->toBe(14400.0);

    $document = app(PrintableDocumentService::class)->generate($certificate, 'tax_receipt', $actor);

    expect($document)->toBeInstanceOf(PrintableDocument::class);
    expect($document->template_code)->toBe('tax_receipt');
    expect($document->document_number)->toBe($certificate->certificate_number.'-VAT');

    $snapshot = $document->source_snapshot;
    expect($snapshot['title'])->toBe('Tax Receipt');
    expect($snapshot['details']['KRA PIN'])->toBe('PVAT12345Z');

    $descriptions = array_column($snapshot['line_items'], 'description');
    expect($descriptions)->toContain('Taxable amount');
    expect(collect($snapshot['line_items'])->firstWhere('description', 'VAT (16.00%)')['amount'])->toBe('14,400.00');
    expect(collect($snapshot['line_items'])->firstWhere('description', 'Total incl. VAT')['amount'])->toBe('104,400.00');

    Storage::disk($document->generated_file_disk)->assertExists($document->generated_file_path);
});
