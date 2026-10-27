<?php

namespace App\Http\Controllers\Backend\Purchasing;

use App\DataTables\PurchaseReceiptDataTable;
use App\Enums\PurchaseRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Purchasing\PurchaseReceiptStoreRequest;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReorderRequest;
use App\Models\Supplier;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Modules\Purchasing\Services\PurchaseReceiptService;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PurchaseReceiptController extends Controller
{
    public function __construct(
        private readonly PurchaseReceiptService $purchaseReceiptService,
        private readonly PrintableDocumentService $printableDocumentService,
    ) {}

    public function index(Request $request, PurchaseReceiptDataTable $dataTable)
    {
        return $dataTable->render('admin.purchasing.receipts.index', [
            'sites' => $this->accessibleSites($request->user()),
        ]);
    }

    public function create(Request $request)
    {
        $approvedRequests = $this->approvedRequests($request);
        $selectedRequest = null;

        if ($request->filled('purchase_request_id')) {
            $selectedRequest = $approvedRequests->firstWhere('id', (int) $request->integer('purchase_request_id'));
        }

        return view('admin.purchasing.receipts.create', [
            'approvedRequests' => $approvedRequests->mapWithKeys(fn (PurchaseReorderRequest $purchaseRequest) => [
                $purchaseRequest->id => "{$purchaseRequest->reorder_number} · {$purchaseRequest->site?->site_name}",
            ])->all(),
            'selectedRequest' => $selectedRequest,
            'suppliers' => Supplier::query()->orderBy('supplier_name')->pluck('supplier_name', 'id')->all(),
            'idempotencyKey' => old('idempotency_key', (string) Str::uuid()),
        ]);
    }

    public function store(PurchaseReceiptStoreRequest $request)
    {
        $purchaseRequest = $this->approvedRequestQuery($request->user())->findOrFail((int) $request->integer('purchase_reorder_request_id'));

        if ((int) $purchaseRequest->site_id !== (int) $request->integer('site_id') || (int) $purchaseRequest->store_id !== (int) $request->integer('store_id')) {
            abort(422);
        }

        $receipt = $this->purchaseReceiptService->receive($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($receipt)->event('created')->log('Recorded purchase receipt');

        return to_route('admin.purchasing.receipts.show', $receipt)->withSuccess(__('Goods receipt posted successfully.'));
    }

    public function show(Request $request, PurchaseReceipt $purchaseReceipt)
    {
        $receipt = $this->findAccessible($request, $purchaseReceipt)->loadMissing([
            'site.project',
            'store',
            'supplier',
            'purchaseRequest.site',
            'purchaseRequest.store',
            'purchaseRequest.items.material.unit',
            'receiver',
            'approver',
            'items.material.unit',
            'attachments.uploader',
            'printableDocuments.logs.actor',
            'printableDocuments.archiveRecords',
            'digitalSignatures.signatureAttachment',
            'digitalSignatures.signer',
        ]);

        return view('admin.purchasing.receipts.show', [
            'receipt' => $receipt,
            'printableTemplates' => $this->printableDocumentService->templatesFor($receipt),
            'printableSourceType' => $this->printableDocumentService->sourceAlias($receipt),
        ]);
    }

    public function print(Request $request, PurchaseReceipt $purchaseReceipt)
    {
        $receipt = $this->findAccessible($request, $purchaseReceipt);

        return $this->printableDocumentService->stream(
            $receipt,
            'purchase_receipt',
            $request->user(),
            $request
        );
    }

    private function queryForUser(Request $request): Builder
    {
        $siteIds = array_keys($this->accessibleSites($request->user()));

        return PurchaseReceipt::query()->whereIn('site_id', $siteIds ?: [0]);
    }

    private function findAccessible(Request $request, PurchaseReceipt $purchaseReceipt): PurchaseReceipt
    {
        return $this->queryForUser($request)->findOrFail($purchaseReceipt->id);
    }

    private function accessibleSites($user): array
    {
        return SiteRepository::accessibleQuery($user)->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }

    private function approvedRequestQuery($user): Builder
    {
        $siteIds = array_keys($this->accessibleSites($user));

        return PurchaseReorderRequest::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->whereIn('status', [PurchaseRequestStatus::Approved->value, PurchaseRequestStatus::Purchased->value]);
    }

    private function approvedRequests(Request $request)
    {
        return $this->approvedRequestQuery($request->user())
            ->with(['site', 'store', 'supplier', 'items.material.unit'])
            ->orderByDesc('authorized_at')
            ->get();
    }
}
