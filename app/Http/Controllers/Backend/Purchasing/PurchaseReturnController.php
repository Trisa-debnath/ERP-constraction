<?php

namespace App\Http\Controllers\Backend\Purchasing;

use App\DataTables\PurchaseReturnDataTable;
use App\Enums\PurchaseReturnStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Purchasing\PurchaseReturnRequest;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReceiptItem;
use App\Models\PurchaseReturn;
use App\Modules\Purchasing\Services\PurchaseReturnService;
use App\Repositories\SiteRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PurchaseReturnController extends Controller
{
    public function __construct(
        private readonly PurchaseReturnService $purchaseReturnService,
    ) {}

    public function index(Request $request, PurchaseReturnDataTable $dataTable)
    {
        return $dataTable->render('admin.purchasing.returns.index', [
            'sites' => $this->accessibleSites($request->user()),
        ]);
    }

    public function create()
    {
        return view('admin.purchasing.returns.create');
    }

    public function store(PurchaseReturnRequest $request)
    {
        $return = $this->purchaseReturnService->create($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($return)->event('created')->log('Created purchase return');

        return to_route('admin.purchasing.returns.show', $return)->withSuccess(__('Purchase return created successfully.'));
    }

    public function show(Request $request, PurchaseReturn $purchaseReturn)
    {
        $return = $this->findAccessible($request, $purchaseReturn)->load([
            'receipt.site.project',
            'receipt.store',
            'receipt.supplier',
            'receipt.items.material.unit',
            'site',
            'store',
            'supplier',
            'requester',
            'approver',
            'completer',
            'items.material.unit',
            'items.receiptItem',
        ]);

        return view('admin.purchasing.returns.show', [
            'return' => $return,
        ]);
    }

    public function submit(Request $request, PurchaseReturn $purchaseReturn)
    {
        $return = $this->findAccessible($request, $purchaseReturn);
        $return = $this->purchaseReturnService->submitForApproval($return, $request->user());

        activity()->causedBy($request->user())->performedOn($return)->event('submitted')->log('Submitted purchase return for approval');

        return to_route('admin.purchasing.returns.show', $return)->withSuccess(__('Purchase return submitted for approval.'));
    }

    public function approve(Request $request, PurchaseReturn $purchaseReturn)
    {
        $return = $this->findAccessible($request, $purchaseReturn);
        $return = $this->purchaseReturnService->approve($return, $request->user());

        activity()->causedBy($request->user())->performedOn($return)->event('approved')->log('Approved and completed purchase return');

        return to_route('admin.purchasing.returns.show', $return)->withSuccess(__('Purchase return approved and stock updated.'));
    }

    public function cancel(Request $request, PurchaseReturn $purchaseReturn)
    {
        $return = $this->findAccessible($request, $purchaseReturn);
        $return = $this->purchaseReturnService->cancel($return, $request->user(), $request->input('remarks'));

        activity()->causedBy($request->user())->performedOn($return)->event('cancelled')->log('Cancelled purchase return');

        return to_route('admin.purchasing.returns.show', $return)->withSuccess(__('Purchase return cancelled.'));
    }

    public function lookupReceipt(Request $request): JsonResponse
    {
        $receiptNumber = trim((string) $request->input('receipt_number', ''));

        if ($receiptNumber === '') {
            return response()->json(['error' => __('Please enter a receipt number.')], 422);
        }

        $siteIds = array_keys($this->accessibleSites($request->user()));

        $receipt = PurchaseReceipt::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->with(['items.material.unit', 'supplier', 'site', 'store'])
            ->where('receipt_number', $receiptNumber)
            ->first();

        if (! $receipt) {
            return response()->json(['error' => __('Receipt not found or not accessible.')], 404);
        }

        $existingReturn = PurchaseReturn::query()
            ->where('purchase_receipt_id', $receipt->id)
            ->where('status', PurchaseReturnStatus::Completed->value)
            ->exists();

        if ($existingReturn) {
            return response()->json(['error' => __('This receipt has already been fully returned.')], 422);
        }

        $items = $receipt->items->map(fn (PurchaseReceiptItem $item) => [
            'purchase_receipt_item_id' => $item->id,
            'material_id' => $item->material_id,
            'material_name' => $item->material?->material_name,
            'material_code' => $item->material?->material_code,
            'unit' => $item->material?->unit?->unit_name,
            'accepted_quantity' => $item->accepted_quantity,
            'quantity_returned' => '0.000',
        ]);

        return response()->json([
            'purchase_receipt_id' => $receipt->id,
            'receipt_number' => $receipt->receipt_number,
            'site_id' => $receipt->site_id,
            'site_name' => $receipt->site?->site_name,
            'store_id' => $receipt->store_id,
            'store_name' => $receipt->store?->store_name,
            'supplier_id' => $receipt->supplier_id,
            'supplier_name' => $receipt->supplier?->supplier_name,
            'received_date' => $receipt->received_date?->format('d M Y'),
            'items' => $items,
        ]);
    }

    private function queryForUser(Request $request): \Illuminate\Database\Eloquent\Builder
    {
        $siteIds = array_keys($this->accessibleSites($request->user()));

        return PurchaseReturn::query()->whereIn('site_id', $siteIds ?: [0]);
    }

    private function findAccessible(Request $request, PurchaseReturn $purchaseReturn): PurchaseReturn
    {
        return $this->queryForUser($request)->findOrFail($purchaseReturn->id);
    }

    private function accessibleSites($user): array
    {
        return SiteRepository::accessibleQuery($user)->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }
}
