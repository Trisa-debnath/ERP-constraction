<?php

namespace App\Modules\Documents\Services;

use App\Enums\ApprovalActionDecision;
use App\Enums\ArchiveStatus;
use App\Enums\PrintableDocumentLogAction;
use App\Models\ApprovalRequest;
use App\Models\CompanyProfile;
use App\Models\DigitalArchiveRecord;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialIssueRequest;
use App\Models\PrintableDocument;
use App\Models\PrintLog;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReorderRequest;
use App\Models\SubcontractorPaymentCertificate;
use App\Models\User;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class PrintableDocumentService
{
    public const TEMPLATE_VERSION = 'v1';

    public function stream(EloquentModel $source, string $templateCode, User $actor, Request $request)
    {
        $document = $this->generate($source, $templateCode, $actor);
        $this->logAction($document, $actor, $request, PrintableDocumentLogAction::Print);

        return Storage::disk($document->generated_file_disk)->response(
            $document->generated_file_path,
            basename($document->generated_file_path),
            ['Content-Type' => 'application/pdf']
        );
    }

    public function download(PrintableDocument $document, User $actor, Request $request)
    {
        $this->logAction($document, $actor, $request, PrintableDocumentLogAction::Download);

        return Storage::disk($document->generated_file_disk)->download(
            $document->generated_file_path,
            basename($document->generated_file_path),
            ['Content-Type' => 'application/pdf']
        );
    }

    public function generate(EloquentModel $source, string $templateCode, User $actor): PrintableDocument
    {
        $source = $this->loadSource($source, $templateCode);
        $isFinal = $this->isFinalState($source, $templateCode);

        if ($isFinal) {
            $existingFiled = PrintableDocument::query()
                ->where('printable_type', $source::class)
                ->where('printable_id', $source->getKey())
                ->where('template_code', $templateCode)
                ->where('archive_status', ArchiveStatus::Filed->value)
                ->latest('generated_at')
                ->first();

            if ($existingFiled && $existingFiled->generated_file_path && Storage::disk($existingFiled->generated_file_disk)->exists($existingFiled->generated_file_path)) {
                return $existingFiled;
            }
        }

        $snapshot = $this->buildSnapshot($source, $templateCode);
        $pdf = Pdf::loadView('admin.printable-documents.pdf', [
            'snapshot' => $snapshot,
            'companyProfile' => CompanyProfile::query()->first(),
        ])->setPaper('a4');

        $binary = $pdf->output();
        $disk = config('construction.storage.private_disk', 'private');
        $path = sprintf(
            'printable-documents/%s/%s/%s-%s.pdf',
            now()->format('Y/m'),
            $templateCode,
            $snapshot['document_number'],
            now()->format('His')
        );

        $pendingDocument = PrintableDocument::query()
            ->where('printable_type', $source::class)
            ->where('printable_id', $source->getKey())
            ->where('template_code', $templateCode)
            ->where('archive_status', ArchiveStatus::Pending->value)
            ->latest('generated_at')
            ->first();

        if ($pendingDocument?->generated_file_path && Storage::disk($pendingDocument->generated_file_disk)->exists($pendingDocument->generated_file_path)) {
            Storage::disk($pendingDocument->generated_file_disk)->delete($pendingDocument->generated_file_path);
        }

        Storage::disk($disk)->put($path, $binary);

        $document = $pendingDocument ?: new PrintableDocument([
            'printable_type' => $source::class,
            'printable_id' => $source->getKey(),
            'template_code' => $templateCode,
        ]);

        $document->fill([
            'site_id' => $snapshot['site_id'],
            'document_number' => $snapshot['document_number'],
            'title' => $snapshot['title'],
            'template_version' => self::TEMPLATE_VERSION,
            'generated_file_disk' => $disk,
            'generated_file_path' => $path,
            'generated_file_hash' => hash('sha256', $binary),
            'source_snapshot' => $snapshot,
            'source_snapshot_hash' => hash('sha256', json_encode($snapshot)),
            'generated_by' => $actor->id,
            'generated_at' => now(),
            'archive_status' => $isFinal ? ArchiveStatus::Filed->value : ArchiveStatus::Pending->value,
            'finalized_at' => $isFinal ? now() : null,
        ])->save();

        if ($isFinal) {
            $this->archiveDocument($document->fresh(), $source, $actor, $snapshot);
        }

        return $document->fresh(['logs.actor', 'archiveRecords']);
    }

    public function accessibleDocument(User $user, PrintableDocument $document): PrintableDocument
    {
        $source = $document->printable;

        abort_if(! $source, 404);
        $this->assertAccessible($user, $source);

        return $document->loadMissing('printable');
    }

    public function resolveAccessibleSource(User $user, string $sourceType, int $sourceId): EloquentModel
    {
        $source = match ($sourceType) {
            'purchase_reorder_request' => PurchaseReorderRequest::query()->findOrFail($sourceId),
            'purchase_receipt' => PurchaseReceipt::query()->findOrFail($sourceId),
            'material_issue_request' => MaterialIssueRequest::query()->findOrFail($sourceId),
            'equipment_movement' => EquipmentMovement::query()->findOrFail($sourceId),
            'equipment_maintenance_record' => EquipmentMaintenanceRecord::query()->findOrFail($sourceId),
            'approval_request' => ApprovalRequest::query()->findOrFail($sourceId),
            'subcontractor_certificate' => SubcontractorPaymentCertificate::query()->findOrFail($sourceId),
            default => abort(404),
        };

        $this->assertAccessible($user, $source);

        return $source;
    }

    public function templatesFor(EloquentModel $source): array
    {
        return match ($source::class) {
            PurchaseReorderRequest::class => [
                ['label' => 'Purchase Reorder', 'template' => 'purchase_reorder_request'],
            ],
            PurchaseReceipt::class => [
                ['label' => 'Goods Receipt', 'template' => 'purchase_receipt'],
            ],
            MaterialIssueRequest::class => [
                ['label' => 'Issuance Request', 'template' => 'material_issue_request'],
                ['label' => 'Confirmation Receipt', 'template' => 'material_issue_confirmation_receipt'],
            ],
            EquipmentMovement::class => [
                ['label' => 'Dispatch Document', 'template' => 'equipment_movement_dispatch'],
                ['label' => 'Arrival Document', 'template' => 'equipment_movement_arrival'],
            ],
            EquipmentMaintenanceRecord::class => [
                ['label' => 'Maintenance Record', 'template' => 'equipment_maintenance'],
            ],
            ApprovalRequest::class => [
                ['label' => 'Approval Summary', 'template' => 'approval_summary'],
            ],
            SubcontractorPaymentCertificate::class => [
                ['label' => 'Payment Certificate', 'template' => 'subcontractor_certificate'],
                ['label' => 'Tax Receipt', 'template' => 'tax_receipt'],
            ],
            default => [],
        };
    }

    public function sourceAlias(EloquentModel $source): string
    {
        return match ($source::class) {
            PurchaseReorderRequest::class => 'purchase_reorder_request',
            PurchaseReceipt::class => 'purchase_receipt',
            MaterialIssueRequest::class => 'material_issue_request',
            EquipmentMovement::class => 'equipment_movement',
            EquipmentMaintenanceRecord::class => 'equipment_maintenance_record',
            ApprovalRequest::class => 'approval_request',
            SubcontractorPaymentCertificate::class => 'subcontractor_certificate',
            default => 'unsupported',
        };
    }

    private function logAction(PrintableDocument $document, User $actor, Request $request, PrintableDocumentLogAction $action): void
    {
        PrintLog::query()->create([
            'printable_document_id' => $document->id,
            'action_type' => $action->value,
            'logged_by' => $actor->id,
            'logged_at' => now(),
            'copies' => 1,
            'ip_address' => $request->ip(),
        ]);

        if ($action === PrintableDocumentLogAction::Print) {
            $document->increment('print_count');
            $document->forceFill(['last_printed_at' => now()])->save();
        }
    }

    private function archiveDocument(PrintableDocument $document, EloquentModel $source, User $actor, array $snapshot): void
    {
        DigitalArchiveRecord::query()->updateOrCreate(
            [
                'printable_document_id' => $document->id,
            ],
            [
                'site_id' => $snapshot['site_id'],
                'source_type' => $source::class,
                'source_id' => $source->getKey(),
                'request_number' => $snapshot['document_number'],
                'equipment_id' => $snapshot['archive']['equipment_id'] ?? null,
                'material_id' => $snapshot['archive']['material_id'] ?? null,
                'record_date' => $snapshot['record_date'],
                'record_status' => $snapshot['record_status'],
                'archive_status' => ArchiveStatus::Filed->value,
                'archive_checksum' => $document->generated_file_hash,
                'template_version' => self::TEMPLATE_VERSION,
                'search_metadata' => $snapshot['archive'],
                'archived_by' => $actor->id,
                'archived_at' => now(),
                'storage_reference' => $document->generated_file_path,
                'remarks' => $snapshot['remarks'] ?? null,
            ]
        );
    }

    private function loadSource(EloquentModel $source, string $templateCode): EloquentModel
    {
        return match ($source::class) {
            PurchaseReorderRequest::class => $source->loadMissing([
                'site.project', 'store', 'requester', 'authorizer', 'items.material.unit', 'items.supplier',
                'approvalRequests.actions.actor', 'digitalSignatures.signatureAttachment', 'digitalSignatures.signer',
            ]),
            PurchaseReceipt::class => $source->loadMissing([
                'site.project', 'store', 'supplier', 'purchaseRequest', 'receiver', 'approver', 'items.material.unit',
                'attachments.uploader', 'digitalSignatures.signatureAttachment', 'digitalSignatures.signer',
            ]),
            MaterialIssueRequest::class => $source->loadMissing([
                'site.project', 'store', 'requester', 'requestedForEmployee', 'siteManagerApprover', 'officeAdminConfirmer',
                'issuer', 'items.material.unit', 'receipt.signatureAttachment', 'returns.items.material.unit',
                'approvalRequests.actions.actor', 'approvalRequests.actions.workflowStep', 'approvalRequests.actions.requestStep',
                'digitalSignatures.signatureAttachment', 'digitalSignatures.signer',
            ]),
            EquipmentMovement::class => $source->loadMissing([
                'equipment.category', 'equipment.assignedSite.project', 'sourceSite.project', 'sourceStore.site', 'destinationSite.project', 'destinationStore.site',
                'creator', 'dispatcher', 'receiver', 'approver', 'approvalRequests.actions.actor',
                'approvalRequests.actions.workflowStep', 'approvalRequests.actions.requestStep',
                'digitalSignatures.signatureAttachment', 'digitalSignatures.signer',
            ]),
            EquipmentMaintenanceRecord::class => $source->loadMissing([
                'plan', 'equipment.category', 'equipment.assignedSite.project', 'site.project', 'supplier', 'approver',
                'creator', 'costItems', 'histories.actor', 'approvalRequests.actions.actor',
                'approvalRequests.actions.workflowStep', 'approvalRequests.actions.requestStep',
                'digitalSignatures.signatureAttachment', 'digitalSignatures.signer',
            ]),
            ApprovalRequest::class => $source->loadMissing([
                'workflow', 'site.project', 'creator', 'submitter', 'currentStep', 'actions.actor', 'steps.actor',
                'actions.workflowStep', 'actions.requestStep',
                'digitalSignatures.signatureAttachment', 'digitalSignatures.signer',
            ]),
            SubcontractorPaymentCertificate::class => $source->loadMissing([
                'contract.subcontractor', 'site.project', 'approver',
                'approvalRequests.actions.actor', 'digitalSignatures.signatureAttachment', 'digitalSignatures.signer',
            ]),
            default => $source,
        };
    }

    private function isFinalState(EloquentModel $source, string $templateCode): bool
    {
        return match ($source::class) {
            PurchaseReorderRequest::class => in_array($source->status?->value ?? $source->status, ['approved', 'purchased', 'closed'], true),
            PurchaseReceipt::class => filled($source->approved_at),
            MaterialIssueRequest::class => $templateCode === 'material_issue_request'
                ? in_array($source->status?->value ?? $source->status, ['confirmed', 'issued', 'closed'], true)
                : filled($source->receipt?->receipt_number),
            EquipmentMovement::class => $templateCode === 'equipment_movement_dispatch'
                ? in_array($source->status?->value ?? $source->status, ['approved', 'received'], true)
                : filled($source->received_at),
            EquipmentMaintenanceRecord::class => in_array($source->status?->value ?? $source->status, ['completed', 'cancelled'], true),
            ApprovalRequest::class => filled($source->completed_at) || in_array($source->status?->value ?? $source->status, ['approved', 'rejected', 'returned', 'cancelled'], true),
            SubcontractorPaymentCertificate::class => in_array($source->status?->value ?? $source->status, ['approved', 'paid'], true),
            default => false,
        };
    }

    private function buildSnapshot(EloquentModel $source, string $templateCode): array
    {
        $base = [
            'template_code' => $templateCode,
            'template_version' => self::TEMPLATE_VERSION,
            'print_date' => now()->format('d M Y, h:i A'),
        ];

        return match ($source::class) {
            PurchaseReorderRequest::class => array_merge($base, $this->purchaseReorderSnapshot($source)),
            PurchaseReceipt::class => array_merge($base, $this->purchaseReceiptSnapshot($source)),
            MaterialIssueRequest::class => array_merge($base, $this->materialIssueSnapshot($source, $templateCode)),
            EquipmentMovement::class => array_merge($base, $this->equipmentMovementSnapshot($source, $templateCode)),
            EquipmentMaintenanceRecord::class => array_merge($base, $this->maintenanceSnapshot($source)),
            ApprovalRequest::class => array_merge($base, $this->approvalSummarySnapshot($source)),
            SubcontractorPaymentCertificate::class => array_merge($base, $templateCode === 'tax_receipt'
                ? $this->subcontractorTaxReceiptSnapshot($source)
                : $this->subcontractorCertificateSnapshot($source)),
            default => $base,
        };
    }

    private function subcontractorTaxReceiptSnapshot(SubcontractorPaymentCertificate $certificate): array
    {
        $contract = $certificate->contract;
        $subcontractor = $contract?->subcontractor;
        $amountBeforeTax = (float) $certificate->amount_before_tax;
        $vatAmount = (float) $certificate->vat_amount;

        return [
            'title' => 'Tax Receipt',
            'document_number' => $certificate->certificate_number.'-VAT',
            'site_id' => $certificate->site_id,
            'site_name' => $certificate->site?->site_name,
            'project_name' => $certificate->site?->project?->project_name,
            'record_date' => optional($certificate->period_to)->toDateString() ?: $certificate->created_at?->toDateString(),
            'record_status' => ucwords(str_replace('_', ' ', $certificate->status?->value ?? $certificate->status)),
            'details' => [
                'Subcontractor' => $subcontractor?->name,
                'KRA PIN' => $subcontractor?->kra_pin ?? '—',
                'VAT Registered' => $subcontractor?->is_vat_registered ? 'Yes' : 'No',
                'Certificate Reference' => $certificate->certificate_number,
                'Contract' => $contract?->contract_number,
            ],
            'line_items' => [[
                'description' => 'Taxable amount',
                'amount' => number_format($amountBeforeTax, 2),
            ], [
                'description' => 'VAT ('.number_format((float) $certificate->vat_percent, 2).'%)',
                'amount' => number_format($vatAmount, 2),
            ], [
                'description' => 'Total incl. VAT',
                'amount' => number_format($amountBeforeTax + $vatAmount, 2),
            ]],
            'approval_history' => [],
            'remarks' => 'This tax receipt is generated on request. Fiscalisation is handled externally.',
            'signatures' => $this->signaturePayload($certificate, [
                'Prepared By' => ['name' => null],
                'Approved By' => ['name' => $certificate->approver?->name],
            ]),
            'archive' => [
                'keywords' => [$certificate->certificate_number.'-VAT', $subcontractor?->name, $subcontractor?->kra_pin],
            ],
        ];
    }

    private function subcontractorCertificateSnapshot(SubcontractorPaymentCertificate $certificate): array
    {
        $contract = $certificate->contract;
        $subcontractor = $contract?->subcontractor;

        return [
            'title' => 'Subcontractor Payment Certificate',
            'document_number' => $certificate->certificate_number,
            'site_id' => $certificate->site_id,
            'site_name' => $certificate->site?->site_name,
            'project_name' => $certificate->site?->project?->project_name,
            'record_date' => optional($certificate->period_to)->toDateString() ?: $certificate->created_at?->toDateString(),
            'record_status' => ucwords(str_replace('_', ' ', $certificate->status?->value ?? $certificate->status)),
            'details' => [
                'Subcontractor' => $subcontractor?->name,
                'KRA PIN' => $subcontractor?->kra_pin ?? '—',
                'Contract' => $contract?->contract_number,
                'Contract Value' => number_format((float) $contract?->contract_value, 2),
                'Period' => (optional($certificate->period_from)->format('d M Y') ?: '—').' → '.(optional($certificate->period_to)->format('d M Y') ?: '—'),
                'Work Done %' => number_format((float) $certificate->work_done_percent, 2).'%',
            ],
            'line_items' => [[
                'description' => 'Work value this period',
                'amount' => number_format((float) $certificate->gross_work_value, 2),
            ], [
                'description' => 'Less retention ('.number_format((float) $certificate->retention_percent, 2).'%)',
                'amount' => '- '.number_format((float) $certificate->retention_amount, 2),
            ], [
                'description' => 'Less advance recovery',
                'amount' => '- '.number_format((float) $certificate->advance_recovery, 2),
            ], [
                'description' => 'Amount before tax',
                'amount' => number_format((float) $certificate->amount_before_tax, 2),
            ], [
                'description' => 'Less withholding ('.number_format((float) $certificate->withholding_percent, 2).'%)',
                'amount' => '- '.number_format((float) $certificate->withholding_amount, 2),
            ], [
                'description' => 'VAT ('.number_format((float) $certificate->vat_percent, 2).'%) — recorded',
                'amount' => number_format((float) $certificate->vat_amount, 2),
            ], [
                'description' => 'Net payable',
                'amount' => number_format((float) $certificate->net_payable, 2),
            ]],
            'approval_history' => $this->approvalHistory($certificate->approvalRequests->first()),
            'remarks' => $certificate->remarks,
            'signatures' => $this->signaturePayload($certificate, [
                'Prepared By' => ['name' => null],
                'Checked By' => ['name' => null],
                'Approved By' => ['name' => $certificate->approver?->name],
            ]),
            'archive' => [
                'keywords' => [$certificate->certificate_number, $contract?->contract_number, $subcontractor?->name, $subcontractor?->kra_pin],
            ],
        ];
    }

    private function purchaseReorderSnapshot(PurchaseReorderRequest $request): array
    {
        return [
            'title' => 'Purchase Reorder Request',
            'document_number' => $request->reorder_number,
            'site_id' => $request->site_id,
            'site_name' => $request->site?->site_name,
            'project_name' => $request->site?->project?->project_name,
            'record_date' => optional($request->required_date)->toDateString() ?: now()->toDateString(),
            'record_status' => ucfirst(str_replace('_', ' ', $request->status?->value ?? $request->status)),
            'details' => [
                'Store' => $request->store?->store_name,
                'Supplier' => $request->supplier?->supplier_name ?? '—',
                'Required Date' => optional($request->required_date)->format('d M Y') ?: '—',
                'Prepared By' => $request->requester?->name ?? '—',
                'Approved By' => $request->authorizer?->name ?? '—',
            ],
            'line_items' => $request->items->map(fn ($item) => [
                'material' => $item->material?->material_name.' ('.$item->material?->material_code.')',
                'current_stock' => $item->current_stock,
                'reorder_level' => $item->reorder_level,
                'requested_quantity' => $item->requested_quantity,
                'approved_quantity' => $item->approved_quantity ?: $item->requested_quantity,
                'supplier' => $item->supplier?->supplier_name ?? '—',
            ])->all(),
            'approval_history' => $this->approvalHistory($request->approvalRequests->first()),
            'remarks' => $request->remarks,
            'signatures' => $this->signaturePayload($request, [
                'Prepared By' => ['name' => $request->requester?->name],
                'Checked By' => ['name' => null],
                'Approved By' => ['name' => $request->authorizer?->name],
            ]),
            'archive' => [
                'keywords' => [$request->reorder_number, $request->site?->site_name, $request->store?->store_name, $request->supplier?->supplier_name],
            ],
        ];
    }

    private function purchaseReceiptSnapshot(PurchaseReceipt $receipt): array
    {
        return [
            'title' => 'Goods Receipt',
            'document_number' => $receipt->receipt_number,
            'site_id' => $receipt->site_id,
            'site_name' => $receipt->site?->site_name,
            'project_name' => $receipt->site?->project?->project_name,
            'record_date' => optional($receipt->received_date)->toDateString() ?: now()->toDateString(),
            'record_status' => 'Approved',
            'details' => [
                'Reorder Number' => $receipt->purchaseRequest?->reorder_number ?? '—',
                'Store' => $receipt->store?->store_name,
                'Supplier' => $receipt->supplier?->supplier_name ?? '—',
                'Received By' => $receipt->receiver?->name ?? '—',
                'Approved By' => $receipt->approver?->name ?? '—',
            ],
            'line_items' => $receipt->items->map(fn ($item) => [
                'material' => $item->material?->material_name.' ('.$item->material?->material_code.')',
                'accepted' => $item->accepted_quantity,
                'rejected' => $item->rejected_quantity,
                'damaged' => $item->damaged_quantity,
                'unit_cost' => number_format((float) $item->actual_unit_cost, 4),
                'total_cost' => number_format((float) $item->total_cost, 4),
            ])->all(),
            'approval_history' => [[
                'step' => 'Receipt Approval',
                'decision' => 'Approved',
                'actor' => $receipt->approver?->name ?? $receipt->receiver?->name ?? 'System',
                'acted_at' => optional($receipt->approved_at)->format('d M Y, h:i A') ?: '—',
                'remarks' => $receipt->remarks,
            ]],
            'remarks' => $receipt->remarks,
            'signatures' => $this->signaturePayload($receipt, [
                'Prepared By' => ['name' => $receipt->receiver?->name],
                'Checked By' => ['name' => $receipt->receiver?->name],
                'Approved By' => ['name' => $receipt->approver?->name],
            ]),
            'archive' => [
                'keywords' => [$receipt->receipt_number, $receipt->purchaseRequest?->reorder_number, $receipt->supplier?->supplier_name],
            ],
        ];
    }

    private function materialIssueSnapshot(MaterialIssueRequest $request, string $templateCode): array
    {
        $isConfirmation = $templateCode === 'material_issue_confirmation_receipt';
        $documentNumber = $isConfirmation
            ? ($request->receipt?->receipt_number ?: $request->confirmation_receipt_number ?: $request->issue_request_number)
            : $request->issue_request_number;

        return [
            'title' => $isConfirmation ? 'Material Confirmation Receipt' : 'Material Issuance Request',
            'document_number' => $documentNumber,
            'site_id' => $request->site_id,
            'site_name' => $request->site?->site_name,
            'project_name' => $request->site?->project?->project_name,
            'record_date' => optional($request->issue_date)->toDateString() ?: now()->toDateString(),
            'record_status' => ucfirst(str_replace('_', ' ', $request->status?->value ?? $request->status)),
            'details' => [
                'Store' => $request->store?->store_name,
                'Requester' => $request->requester?->name ?? '—',
                'Receiver' => $request->receipt?->receiver_name ?: ($request->receiver_name ?: $request->requestedForEmployee?->name ?? '—'),
                'Confirmation Receipt' => $request->confirmation_receipt_number ?: '—',
                'Issue Receipt' => $request->receipt?->receipt_number ?: '—',
            ],
            'line_items' => $request->items->map(fn ($item) => [
                'material' => $item->material?->material_name.' ('.$item->material?->material_code.')',
                'requested' => $item->quantity_requested,
                'approved' => $item->quantity_approved,
                'confirmed' => $item->quantity_confirmed,
                'issued' => $item->quantity_issued,
                'returned' => $item->quantity_returned_total,
            ])->all(),
            'approval_history' => $this->approvalHistory($request->approvalRequests->first()),
            'remarks' => $request->remarks,
            'signatures' => $this->signaturePayload($request, [
                'Prepared By' => ['name' => $isConfirmation ? ($request->issuer?->name ?? $request->requester?->name) : $request->requester?->name],
                'Checked By' => ['name' => $request->siteManagerApprover?->name],
                'Approved By' => ['name' => $request->officeAdminConfirmer?->name],
                'Receiver' => ['name' => $request->receipt?->receiver_name ?: $request->receiver_name],
            ], $request->receipt?->signatureAttachment),
            'archive' => [
                'request_number' => $request->issue_request_number,
                'keywords' => [$documentNumber, $request->site?->site_name, $request->store?->store_name],
            ],
        ];
    }

    private function equipmentMovementSnapshot(EquipmentMovement $movement, string $templateCode): array
    {
        $isArrival = $templateCode === 'equipment_movement_arrival';

        return [
            'title' => $isArrival ? 'Equipment Arrival Receipt' : 'Equipment Dispatch Document',
            'document_number' => $movement->movement_number,
            'site_id' => $movement->destination_site_id ?? $movement->source_site_id,
            'site_name' => $isArrival ? ($movement->destinationSite?->site_name ?? 'Central pool / return') : ($movement->sourceSite?->site_name ?? 'Unassigned'),
            'project_name' => $isArrival ? $movement->destinationSite?->project?->project_name : $movement->sourceSite?->project?->project_name,
            'record_date' => optional($movement->movement_date)->toDateString() ?: now()->toDateString(),
            'record_status' => ucfirst(str_replace('_', ' ', $movement->status?->value ?? $movement->status)),
            'details' => [
                'Equipment' => $movement->equipment?->equipment_name.' ('.$movement->equipment?->equipment_code.')',
                'Source Site' => $movement->sourceSite?->site_name ?? 'Unassigned',
                'Source Store' => $movement->sourceStore?->store_name ?? '—',
                'Destination Site' => $movement->destinationSite?->site_name ?? 'Central pool / return',
                'Destination Store' => $movement->destinationStore?->store_name ?? '—',
                'Dispatch Time' => trim(($movement->movement_date?->format('d M Y') ?: '').' '.($movement->movement_time ?: '')),
                'Arrival Time' => optional($movement->received_at)->format('d M Y, h:i A') ?: '—',
            ],
            'line_items' => [[
                'condition' => $isArrival ? ($movement->receipt_condition?->value ?? $movement->receipt_condition) : ($movement->machine_condition?->value ?? $movement->machine_condition),
                'working_status' => $isArrival ? ($movement->receipt_working_status?->value ?? $movement->receipt_working_status) : ($movement->working_status?->value ?? $movement->working_status),
                'mileage' => $isArrival ? $movement->receipt_mileage_reading : $movement->mileage_reading,
                'hour_meter' => $isArrival ? $movement->receipt_hour_meter_reading : $movement->hour_meter_reading,
                'location' => $isArrival ? $movement->receipt_location : data_get($movement->metadata, 'source_location'),
            ]],
            'approval_history' => $this->approvalHistory($movement->approvalRequests->first()),
            'remarks' => $isArrival ? $movement->discrepancy_notes : $movement->remarks,
            'signatures' => $this->signaturePayload($movement, [
                'Prepared By' => ['name' => $movement->creator?->name],
                'Checked By' => ['name' => $isArrival ? $movement->receiver?->name : $movement->dispatcher?->name],
                'Approved By' => ['name' => $movement->approver?->name],
            ]),
            'archive' => [
                'request_number' => $movement->movement_number,
                'equipment_id' => $movement->equipment_id,
                'keywords' => [$movement->movement_number, $movement->equipment?->equipment_code, $movement->sourceSite?->site_name, $movement->destinationSite?->site_name],
            ],
        ];
    }

    private function maintenanceSnapshot(EquipmentMaintenanceRecord $record): array
    {
        return [
            'title' => 'Equipment Maintenance Record',
            'document_number' => $record->maintenance_number,
            'site_id' => $record->site_id,
            'site_name' => $record->site?->site_name,
            'project_name' => $record->site?->project?->project_name,
            'record_date' => optional($record->service_date)->toDateString() ?: now()->toDateString(),
            'record_status' => ucfirst(str_replace('_', ' ', $record->status?->value ?? $record->status)),
            'details' => [
                'Equipment' => $record->equipment?->equipment_name.' ('.$record->equipment?->equipment_code.')',
                'Maintenance Type' => $record->maintenance_type,
                'Vendor' => $record->supplier?->supplier_name ?: ($record->technician_vendor_name ?: '—'),
                'Current Mileage' => $record->current_mileage,
                'Current Hour Meter' => $record->current_hour_meter,
            ],
            'line_items' => $record->costItems->map(fn ($item) => [
                'category' => $item->cost_category ?: 'General',
                'item_name' => $item->item_name,
                'quantity' => $item->quantity,
                'unit_cost' => number_format((float) $item->unit_cost, 2),
                'total_cost' => number_format((float) $item->total_cost, 2),
            ])->all(),
            'approval_history' => $this->approvalHistory($record->approvalRequests->first()),
            'remarks' => $record->remarks,
            'signatures' => $this->signaturePayload($record, [
                'Prepared By' => ['name' => $record->creator?->name],
                'Checked By' => ['name' => $record->technician_vendor_name],
                'Approved By' => ['name' => $record->approver?->name],
            ]),
            'archive' => [
                'request_number' => $record->maintenance_number,
                'equipment_id' => $record->equipment_id,
                'keywords' => [$record->maintenance_number, $record->equipment?->equipment_code, $record->site?->site_name],
            ],
        ];
    }

    private function approvalSummarySnapshot(ApprovalRequest $approvalRequest): array
    {
        $lastAction = $approvalRequest->actions->last();

        return [
            'title' => 'Approval Summary',
            'document_number' => $approvalRequest->request_number,
            'site_id' => $approvalRequest->site_id,
            'site_name' => $approvalRequest->site?->site_name,
            'project_name' => $approvalRequest->site?->project?->project_name,
            'record_date' => optional($approvalRequest->submitted_at)->toDateString() ?: now()->toDateString(),
            'record_status' => ucfirst(str_replace('_', ' ', $approvalRequest->status?->value ?? $approvalRequest->status)),
            'details' => [
                'Workflow' => $approvalRequest->workflow?->name ?? '—',
                'Title' => $approvalRequest->title,
                'Submitted By' => $approvalRequest->submitter?->name ?? $approvalRequest->creator?->name ?? '—',
                'Completed At' => optional($approvalRequest->completed_at)->format('d M Y, h:i A') ?: '—',
            ],
            'line_items' => [[
                'summary' => $approvalRequest->summary,
                'payload' => json_encode($approvalRequest->payload, JSON_UNESCAPED_UNICODE),
            ]],
            'approval_history' => $this->approvalHistory($approvalRequest),
            'remarks' => $lastAction?->remarks,
            'signatures' => $this->signaturePayload($approvalRequest, [
                'Prepared By' => ['name' => $approvalRequest->creator?->name],
                'Checked By' => ['name' => $approvalRequest->submitter?->name],
                'Approved By' => ['name' => $lastAction?->decision === ApprovalActionDecision::Approved ? $lastAction?->actor?->name : null],
            ]),
            'archive' => [
                'request_number' => $approvalRequest->request_number,
                'keywords' => [$approvalRequest->request_number, $approvalRequest->title, $approvalRequest->workflow?->name],
            ],
        ];
    }

    private function approvalHistory(?ApprovalRequest $approvalRequest): array
    {
        if (! $approvalRequest) {
            return [];
        }

        return $approvalRequest->actions->map(fn ($action) => [
            'step' => $action->requestStep?->step_name ?? $action->workflowStep?->step_name ?? 'Workflow Step',
            'decision' => ucfirst(str_replace('_', ' ', $action->decision?->value ?? $action->decision)),
            'actor' => $action->actor?->name ?? 'System',
            'acted_at' => optional($action->action_at)->format('d M Y, h:i A') ?: '—',
            'remarks' => $action->remarks,
        ])->all();
    }

    private function signaturePayload(EloquentModel $source, array $roles, $fallbackAttachment = null): array
    {
        $signatures = $source->digitalSignatures
            ->groupBy('signature_role')
            ->map(fn (Collection $items) => $items->sortByDesc('signed_at')->first());

        return collect($roles)->map(function (array $defaults, string $role) use ($signatures, $fallbackAttachment) {
            $signature = $signatures->get($role);

            return [
                'role' => $role,
                'name' => $signature?->signer_name ?? ($defaults['name'] ?? '—'),
                'mode' => $signature?->signature_mode?->value ?? 'physical_placeholder',
                'typed_acknowledgement' => $signature?->typed_acknowledgement,
                'attachment_download_url' => $signature?->signatureAttachment
                    ? route('admin.attachments.download', $signature->signatureAttachment)
                    : ($role === 'Receiver' && $fallbackAttachment ? route('admin.attachments.download', $fallbackAttachment) : null),
                'placeholder' => $signature === null,
                'signed_at' => optional($signature?->signed_at)->format('d M Y, h:i A'),
                'remarks' => $signature?->remarks,
            ];
        })->values()->all();
    }

    private function assertAccessible(User $user, EloquentModel $source): void
    {
        match ($source::class) {
            PurchaseReorderRequest::class, PurchaseReceipt::class, MaterialIssueRequest::class, ApprovalRequest::class, SubcontractorPaymentCertificate::class => SiteRepository::accessibleFindOrFail($user, (int) $source->site_id),
            EquipmentMovement::class, EquipmentMaintenanceRecord::class => EquipmentRepository::accessibleFindOrFail($user, (int) $source->equipment_id),
            default => abort(404),
        };
    }
}
