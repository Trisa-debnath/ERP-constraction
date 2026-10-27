<?php

namespace App\Http\Controllers\Backend\Subcontractors;

use App\DataTables\SubcontractorPaymentCertificateDataTable;
use App\Enums\PaymentCertificateStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Subcontractors\PaymentCertificateRequest;
use App\Models\SubcontractorContract;
use App\Models\SubcontractorPaymentCertificate;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Modules\Subcontractors\Exports\SubcontractorPaymentExport;
use App\Modules\Subcontractors\Services\PaymentCertificateService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

class PaymentCertificateController extends Controller
{
    public function __construct(
        private readonly PaymentCertificateService $service,
        private readonly PrintableDocumentService $printableDocumentService,
    ) {}

    public function index(SubcontractorPaymentCertificateDataTable $dataTable)
    {
        return $dataTable->render('admin.subcontractors.certificates.index', [
            'statuses' => PaymentCertificateStatus::options(),
        ]);
    }

    public function create()
    {
        return view('admin.subcontractors.certificates.create', [
            'certificate' => new SubcontractorPaymentCertificate([
                'status' => PaymentCertificateStatus::Draft,
                'work_done_percent' => 0,
                'advance_recovery' => 0,
            ]),
            'contracts' => $this->contractOptions(),
        ]);
    }

    public function store(PaymentCertificateRequest $request)
    {
        $contract = SubcontractorContract::query()->findOrFail($request->integer('contract_id'));
        $certificate = $this->service->create($contract, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($certificate)->event('created')->log('Created payment certificate');

        return to_route('admin.subcontractors.certificates.show', $certificate)->withSuccess(__('Payment certificate created successfully.'));
    }

    public function show(SubcontractorPaymentCertificate $certificate)
    {
        $certificate->load(['contract.subcontractor', 'site', 'approver']);

        return view('admin.subcontractors.certificates.show', [
            'certificate' => $certificate,
        ]);
    }

    public function edit(SubcontractorPaymentCertificate $certificate)
    {
        $certificate->load('contract.subcontractor');

        return view('admin.subcontractors.certificates.edit', [
            'certificate' => $certificate,
            'contracts' => $this->contractOptions(),
        ]);
    }

    public function update(PaymentCertificateRequest $request, SubcontractorPaymentCertificate $certificate)
    {
        $certificate = $this->service->update($certificate, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($certificate)->event('updated')->log('Updated payment certificate');

        return to_route('admin.subcontractors.certificates.show', $certificate)->withSuccess(__('Payment certificate updated successfully.'));
    }

    public function submit(Request $request, SubcontractorPaymentCertificate $certificate)
    {
        $this->service->submit($certificate);

        return back()->withSuccess(__('Certificate submitted for approval.'));
    }

    public function approve(Request $request, SubcontractorPaymentCertificate $certificate)
    {
        $this->service->approve($certificate, $request->user());

        return back()->withSuccess(__('Certificate approved.'));
    }

    public function reject(Request $request, SubcontractorPaymentCertificate $certificate)
    {
        $this->service->reject($certificate);

        return back()->withSuccess(__('Certificate rejected.'));
    }

    public function pay(Request $request, SubcontractorPaymentCertificate $certificate)
    {
        $this->service->markPaid($certificate);

        return back()->withSuccess(__('Certificate marked as paid.'));
    }

    public function print(Request $request, SubcontractorPaymentCertificate $certificate)
    {
        return $this->printableDocumentService->stream(
            $certificate,
            'subcontractor_certificate',
            $request->user(),
            $request,
        );
    }

    public function printReceipt(Request $request, SubcontractorPaymentCertificate $certificate)
    {
        return $this->printableDocumentService->stream(
            $certificate,
            'tax_receipt',
            $request->user(),
            $request,
        );
    }

    public function export(Request $request)
    {
        $status = strtolower($request->string('status')->toString());

        $certificates = SubcontractorPaymentCertificate::query()
            ->with('contract.subcontractor')
            ->whereNotIn('status', ['draft', 'rejected', 'cancelled'])
            ->when(in_array($status, ['approved', 'paid'], true), fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->get();

        $format = strtolower($request->string('format')->toString()) === 'xlsx' ? 'xlsx' : 'csv';
        $writer = $format === 'xlsx' ? ExcelWriter::XLSX : ExcelWriter::CSV;

        activity()->causedBy($request->user())->event('exported')->log('Exported subcontractor payments ('.$format.')');

        return Excel::download(new SubcontractorPaymentExport($certificates), 'subcontractor-payments.'.$format, $writer);
    }

    private function contractOptions(): array
    {
        return SubcontractorContract::query()
            ->with('subcontractor')
            ->orderByDesc('id')
            ->get()
            ->mapWithKeys(fn (SubcontractorContract $contract) => [
                $contract->id => $contract->contract_number.' — '.($contract->subcontractor?->name ?? ''),
            ])
            ->all();
    }
}
