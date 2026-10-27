<?php

namespace App\Modules\Reporting\Services;

use App\Enums\InventoryTransactionType;
use App\Enums\MaterialIssueStatus;
use App\Enums\MaterialReportType;
use App\Enums\MaterialTransferStatus;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\Supplier;
use App\Models\SiteStore;
use App\Modules\Reporting\DTOs\MaterialReportExportDTO;
use App\Modules\Reporting\DTOs\MaterialReportFilterDTO;
use App\Modules\Reporting\DTOs\MaterialReportSummaryDTO;
use App\Modules\Reporting\Repositories\MaterialReportRepository;
use App\Repositories\SiteRepository;
use Illuminate\Support\Collection;

class MaterialReportService
{
    public function __construct(
        private readonly MaterialReportRepository $repository,
    ) {}

    public function overview(): array
    {
        return collect(MaterialReportType::cases())->map(fn (MaterialReportType $type) => [
            'type' => $type,
            'title' => $type->label(),
            'description' => $type->description(),
            'route' => route($type->routeName()),
        ])->all();
    }

    public function build(MaterialReportType $type, array $validated, $user): array
    {
        $filters = MaterialReportFilterDTO::fromArray($validated);
        $dataset = $this->dataset($type, $filters, $user);

        return [
            'type' => $type,
            'filters' => $filters->toArray(),
            'tableRows' => $dataset['rows'],
            'summary' => MaterialReportSummaryDTO::fromArray($dataset['cards'], $dataset['footer_totals']),
            'summaryCards' => $dataset['cards'],
            'footerTotals' => $dataset['footer_totals'],
            'columns' => $dataset['columns'],
            'recentExports' => app(ReportExportService::class)->recentFor($type->exportKey(), $user),
            'filterOptions' => $this->filterOptions($user),
        ];
    }

    public function buildStockReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::Stock, $validated, $user);
    }

    public function buildMaterialCostReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::MaterialCost, $validated, $user);
    }

    public function buildSiteMaterialCostReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::SiteMaterialCost, $validated, $user);
    }

    public function buildReceiptReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::Receipts, $validated, $user);
    }

    public function buildIssueReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::Issues, $validated, $user);
    }

    public function buildTransferReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::Transfers, $validated, $user);
    }

    public function buildConsumptionReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::Consumption, $validated, $user);
    }

    public function buildWastageReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::Wastage, $validated, $user);
    }

    public function buildAdjustmentReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::Adjustments, $validated, $user);
    }

    public function buildValuationReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::Valuation, $validated, $user);
    }

    public function buildMaterialLedgerReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::MaterialLedger, $validated, $user);
    }

    public function buildMaterialMovementReport(array $validated, $user): array
    {
        return $this->build(MaterialReportType::MaterialMovement, $validated, $user);
    }

    public function tableRows(MaterialReportType $type, array $validated, $user): Collection
    {
        return collect($this->build($type, $validated, $user)['tableRows']);
    }

    public function exportData(MaterialReportType $type, array $validated, $user): array
    {
        $report = $this->build($type, $validated, $user);
        $columns = $report['columns'];
        $rows = collect($report['tableRows'])->map(
            fn (array $row) => collect($columns)->map(fn (array $column) => $row[$column['key']] ?? '—')->all()
        )->all();

        $export = new MaterialReportExportDTO(
            title: $type->label(),
            summary: collect($report['summaryCards'])->mapWithKeys(fn (array $card) => [$card['label'] => $card['value']])->all(),
            headings: collect($columns)->pluck('label')->all(),
            rows: $rows,
            rowCount: count($rows),
        );

        return [
            'title' => $export->title,
            'summary' => $export->summary,
            'headings' => $export->headings,
            'rows' => $export->rows,
            'row_count' => $export->rowCount,
        ];
    }

    public function filterOptions($user): array
    {
        $sites = SiteRepository::accessibleQuery($user)->with('project')->orderBy('site_name')->get();
        $siteIds = $sites->pluck('id')->all();

        return [
            'projects' => $sites->pluck('project')->filter()->unique('id')->sortBy('project_name')->values(),
            'sites' => $sites,
            'stores' => SiteStore::query()->whereIn('site_id', $siteIds ?: [0])->orderBy('store_name')->get(),
            'materials' => Material::query()->active()->with(['category', 'unit'])->orderBy('material_name')->get(),
            'materialCategories' => MaterialCategory::query()->orderBy('name')->get(),
            'suppliers' => Supplier::query()->orderBy('supplier_name')->get(),
            'issueStatuses' => MaterialIssueStatus::options(),
            'transferStatuses' => MaterialTransferStatus::options(),
            'adjustmentStatuses' => \App\Enums\ApprovalDecision::options(),
            'adjustmentTypes' => [
                'positive' => 'Positive',
                'negative' => 'Negative',
            ],
            'movementTypes' => [
                'receipt' => 'Receipt',
                'issue' => 'Issue',
                'return' => 'Return',
                'transfer_in' => 'Transfer In',
                'transfer_out' => 'Transfer Out',
                'adjustment' => 'Adjustment',
                'wastage' => 'Wastage',
            ],
        ];
    }

    private function dataset(MaterialReportType $type, MaterialReportFilterDTO $filters, $user): array
    {
        return match ($type) {
            MaterialReportType::Stock => $this->stockDataset($filters, $user),
            MaterialReportType::MaterialCost => $this->materialCostDataset($filters, $user),
            MaterialReportType::SiteMaterialCost => $this->siteMaterialCostDataset($filters, $user),
            MaterialReportType::Receipts => $this->receiptDataset($filters, $user),
            MaterialReportType::Issues => $this->issueDataset($filters, $user),
            MaterialReportType::Transfers => $this->transferDataset($filters, $user),
            MaterialReportType::Consumption => $this->consumptionDataset($filters, $user),
            MaterialReportType::Wastage => $this->wastageDataset($filters, $user),
            MaterialReportType::Adjustments => $this->adjustmentDataset($filters, $user),
            MaterialReportType::Valuation => $this->valuationDataset($filters, $user),
            MaterialReportType::MaterialLedger => $this->ledgerDataset($filters, $user),
            MaterialReportType::MaterialMovement => $this->movementDataset($filters, $user),
        };
    }

    private function stockDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $stockDate = $filters->stockDate ?? now()->toDateString();
        $transactions = $this->repository->inventoryTransactionsUntil($filters, $user, $stockDate);
        $stocks = $this->repository->siteStocks($filters, $user);
        $rows = $stocks->map(function ($stock) use ($transactions, $stockDate) {
            $matching = $transactions->filter(fn ($t) => (int) $t->site_id === (int) $stock->site_id
                && (int) $t->store_id === (int) $stock->store_id
                && (int) $t->material_id === (int) $stock->material_id);

            $opening = round((float) $matching->filter(fn ($t) => $t->transaction_date?->toDateString() < $stockDate)->sum(fn ($t) => (float) $t->quantity_in - (float) $t->quantity_out), 3);
            $sameDay = $matching->filter(fn ($t) => $t->transaction_date?->toDateString() === $stockDate);
            $received = round((float) $sameDay->where('transaction_type', InventoryTransactionType::PurchaseReceipt)->sum('quantity_in'), 3);
            $issued = round((float) $sameDay->where('transaction_type', InventoryTransactionType::MaterialIssue)->sum('quantity_out'), 3);
            $returned = round((float) $sameDay->where('transaction_type', InventoryTransactionType::MaterialReturn)->sum('quantity_in'), 3);
            $transferIn = round((float) $sameDay->where('transaction_type', InventoryTransactionType::TransferReceipt)->sum('quantity_in'), 3);
            $transferOut = round((float) $sameDay->where('transaction_type', InventoryTransactionType::TransferDispatch)->sum('quantity_out'), 3);
            $adjustment = round((float) $sameDay->filter(fn ($t) => in_array($t->transaction_type, [
                InventoryTransactionType::PositiveAdjustment,
                InventoryTransactionType::NegativeAdjustment,
                InventoryTransactionType::Correction,
            ], true))->sum(fn ($t) => (float) $t->quantity_in - (float) $t->quantity_out), 3);
            $closing = round($opening + $received - $issued + $returned + $transferIn - $transferOut + $adjustment, 3);
            $value = round($closing * (float) $stock->average_cost, 2);

            return [
                'project' => $stock->site?->project?->project_name ?? '—',
                'site' => $stock->site?->site_name ?? '—',
                'store' => $stock->store?->store_name ?? '—',
                'material_code' => $stock->material?->material_code ?? '—',
                'material_name' => $stock->material?->material_name ?? '—',
                'category' => $stock->material?->category?->name ?? '—',
                'unit' => $stock->material?->unit?->name ?? '—',
                'opening_stock' => number_format($opening, 3),
                'received_qty' => number_format($received, 3),
                'issued_qty' => number_format($issued, 3),
                'returned_qty' => number_format($returned, 3),
                'transfer_in' => number_format($transferIn, 3),
                'transfer_out' => number_format($transferOut, 3),
                'adjustment_qty' => number_format($adjustment, 3),
                'closing_stock' => number_format($closing, 3),
                'average_cost' => number_format((float) $stock->average_cost, 4),
                'current_stock_value' => number_format($value, 2),
                '_opening_stock' => $opening,
                '_received_qty' => $received,
                '_issued_qty' => $issued,
                '_closing_stock' => $closing,
                '_current_stock_value' => $value,
            ];
        })->values();

        return [
            'columns' => [
                ['key' => 'material_code', 'label' => 'Material Code'],
                ['key' => 'material_name', 'label' => 'Material Name'],
                ['key' => 'category', 'label' => 'Category'],
                ['key' => 'unit', 'label' => 'Unit'],
                ['key' => 'opening_stock', 'label' => 'Opening Stock'],
                ['key' => 'received_qty', 'label' => 'Received Qty'],
                ['key' => 'issued_qty', 'label' => 'Issued Qty'],
                ['key' => 'returned_qty', 'label' => 'Returned Qty'],
                ['key' => 'transfer_in', 'label' => 'Transfer In'],
                ['key' => 'transfer_out', 'label' => 'Transfer Out'],
                ['key' => 'adjustment_qty', 'label' => 'Adjustment Qty'],
                ['key' => 'closing_stock', 'label' => 'Closing Stock'],
                ['key' => 'average_cost', 'label' => 'Average Cost'],
                ['key' => 'current_stock_value', 'label' => 'Current Stock Value'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Materials', 'value' => $rows->count()],
                ['label' => 'Total Opening Stock', 'value' => number_format((float) $rows->sum('_opening_stock'), 3)],
                ['label' => 'Total Received Qty', 'value' => number_format((float) $rows->sum('_received_qty'), 3)],
                ['label' => 'Total Issued Qty', 'value' => number_format((float) $rows->sum('_issued_qty'), 3)],
                ['label' => 'Total Closing Stock', 'value' => number_format((float) $rows->sum('_closing_stock'), 3)],
                ['label' => 'Total Stock Value', 'value' => number_format((float) $rows->sum('_current_stock_value'), 2)],
            ],
            'footer_totals' => [
                'Opening Stock' => number_format((float) $rows->sum('_opening_stock'), 3),
                'Received Qty' => number_format((float) $rows->sum('_received_qty'), 3),
                'Issued Qty' => number_format((float) $rows->sum('_issued_qty'), 3),
                'Closing Stock' => number_format((float) $rows->sum('_closing_stock'), 3),
                'Stock Value' => number_format((float) $rows->sum('_current_stock_value'), 2),
            ],
        ];
    }

    private function receiptDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $receipts = $this->repository->purchaseReceipts($filters, $user);
        $rows = $receipts->flatMap(function ($receipt) use ($filters) {
            return $receipt->items
                ->when($filters->materialId, fn (Collection $items) => $items->where('material_id', $filters->materialId))
                ->map(function ($item) use ($receipt) {
                    $status = $receipt->approved_at ? 'Approved' : 'Pending';

                    return [
                        'receipt_number' => $receipt->receipt_number,
                        'receipt_date' => optional($receipt->received_date)->format('Y-m-d') ?? '—',
                        'project' => $receipt->site?->project?->project_name ?? '—',
                        'site' => $receipt->site?->site_name ?? '—',
                        'store' => $receipt->store?->store_name ?? '—',
                        'supplier' => $receipt->supplier?->supplier_name ?? '—',
                        'material' => $item->material?->material_name ?? '—',
                        'quantity' => number_format((float) $item->accepted_quantity, 3),
                        'unit' => $item->material?->unit?->name ?? '—',
                        'unit_cost' => number_format((float) $item->actual_unit_cost, 4),
                        'total_cost' => number_format((float) $item->total_cost, 2),
                        'status' => $status,
                        'received_by' => $receipt->receiver?->name ?? '—',
                        'approved_by' => $receipt->approver?->name ?? '—',
                        '_quantity' => (float) $item->accepted_quantity,
                        '_total_cost' => (float) $item->total_cost,
                        '_receipt_id' => $receipt->id,
                        '_approved' => (bool) $receipt->approved_at,
                    ];
                });
        })->values();

        if ($filters->status) {
            $rows = $rows->filter(fn (array $row) => str($row['status'])->lower()->value() === str($filters->status)->lower()->value())->values();
        }

        return [
            'columns' => [
                ['key' => 'receipt_number', 'label' => 'Receipt Number'],
                ['key' => 'receipt_date', 'label' => 'Receipt Date'],
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'store', 'label' => 'Store'],
                ['key' => 'supplier', 'label' => 'Supplier'],
                ['key' => 'material', 'label' => 'Material'],
                ['key' => 'quantity', 'label' => 'Quantity'],
                ['key' => 'unit', 'label' => 'Unit'],
                ['key' => 'unit_cost', 'label' => 'Unit Cost'],
                ['key' => 'total_cost', 'label' => 'Total Cost'],
                ['key' => 'status', 'label' => 'Status'],
                ['key' => 'received_by', 'label' => 'Received By'],
                ['key' => 'approved_by', 'label' => 'Approved By'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Receipts', 'value' => $rows->pluck('_receipt_id')->unique()->count()],
                ['label' => 'Total Received Quantity', 'value' => number_format((float) $rows->sum('_quantity'), 3)],
                ['label' => 'Total Receipt Cost', 'value' => number_format((float) $rows->sum('_total_cost'), 2)],
                ['label' => 'Pending Receipts', 'value' => $rows->where('_approved', false)->pluck('_receipt_id')->unique()->count()],
                ['label' => 'Approved Receipts', 'value' => $rows->where('_approved', true)->pluck('_receipt_id')->unique()->count()],
            ],
            'footer_totals' => [
                'Total Quantity' => number_format((float) $rows->sum('_quantity'), 3),
                'Total Cost' => number_format((float) $rows->sum('_total_cost'), 2),
            ],
        ];
    }

    private function issueDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $issues = $this->repository->materialIssues($filters, $user);
        $rows = $issues->flatMap(function ($issue) use ($filters) {
            return $issue->items
                ->when($filters->materialId, fn (Collection $items) => $items->where('material_id', $filters->materialId))
                ->map(function ($item) use ($issue) {
                    $net = (float) $item->quantity_issued - (float) $item->quantity_returned_total;

                    return [
                        'issue_number' => $issue->issue_request_number,
                        'issue_date' => optional($issue->issue_date)->format('Y-m-d') ?? '—',
                        'project' => $issue->site?->project?->project_name ?? '—',
                        'site' => $issue->site?->site_name ?? '—',
                        'store' => $issue->store?->store_name ?? '—',
                        'material' => $item->material?->material_name ?? '—',
                        'issued_quantity' => number_format((float) $item->quantity_issued, 3),
                        'return_quantity' => number_format((float) $item->quantity_returned_total, 3),
                        'net_issued_quantity' => number_format($net, 3),
                        'unit' => $item->material?->unit?->name ?? '—',
                        'purpose' => $issue->purpose_of_use ?? '—',
                        'status' => MaterialIssueStatus::options()[$issue->status?->value ?? $issue->status] ?? '—',
                        'requested_by' => $issue->requester?->name ?? '—',
                        'approved_by' => $issue->siteManagerApprover?->name ?? '—',
                        '_issued_quantity' => (float) $item->quantity_issued,
                        '_return_quantity' => (float) $item->quantity_returned_total,
                        '_net_issued_quantity' => $net,
                        '_issue_id' => $issue->id,
                    ];
                });
        })->values();

        return [
            'columns' => [
                ['key' => 'issue_number', 'label' => 'Issue Number'],
                ['key' => 'issue_date', 'label' => 'Issue Date'],
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'store', 'label' => 'Store'],
                ['key' => 'material', 'label' => 'Material'],
                ['key' => 'issued_quantity', 'label' => 'Issued Quantity'],
                ['key' => 'return_quantity', 'label' => 'Return Quantity'],
                ['key' => 'net_issued_quantity', 'label' => 'Net Issued Quantity'],
                ['key' => 'unit', 'label' => 'Unit'],
                ['key' => 'purpose', 'label' => 'Purpose'],
                ['key' => 'status', 'label' => 'Status'],
                ['key' => 'requested_by', 'label' => 'Requested By'],
                ['key' => 'approved_by', 'label' => 'Approved By'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Issues', 'value' => $rows->pluck('_issue_id')->unique()->count()],
                ['label' => 'Total Issued Qty', 'value' => number_format((float) $rows->sum('_issued_quantity'), 3)],
                ['label' => 'Total Returned Qty', 'value' => number_format((float) $rows->sum('_return_quantity'), 3)],
                ['label' => 'Net Issued Qty', 'value' => number_format((float) $rows->sum('_net_issued_quantity'), 3)],
            ],
            'footer_totals' => [
                'Total Issued Qty' => number_format((float) $rows->sum('_issued_quantity'), 3),
                'Total Returned Qty' => number_format((float) $rows->sum('_return_quantity'), 3),
                'Total Net Issued Qty' => number_format((float) $rows->sum('_net_issued_quantity'), 3),
            ],
        ];
    }

    private function transferDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $transfers = $this->repository->materialTransfers($filters, $user);
        $rows = $transfers->flatMap(function ($transfer) use ($filters) {
            return $transfer->items
                ->when($filters->materialId, fn (Collection $items) => $items->where('material_id', $filters->materialId))
                ->map(function ($item) use ($transfer) {
                    $quantity = (float) ($item->quantity_dispatched ?: $item->quantity_approved ?: $item->quantity_requested);

                    return [
                        'transfer_number' => $transfer->transfer_number,
                        'transfer_date' => optional($transfer->transfer_date)->format('Y-m-d') ?? '—',
                        'source_project' => $transfer->sourceSite?->project?->project_name ?? '—',
                        'source_site' => $transfer->sourceSite?->site_name ?? '—',
                        'source_store' => $transfer->sourceStore?->store_name ?? '—',
                        'destination_project' => $transfer->destinationSite?->project?->project_name ?? '—',
                        'destination_site' => $transfer->destinationSite?->site_name ?? '—',
                        'destination_store' => $transfer->destinationStore?->store_name ?? '—',
                        'material' => $item->material?->material_name ?? '—',
                        'quantity' => number_format($quantity, 3),
                        'unit' => $item->material?->unit?->name ?? '—',
                        'status' => MaterialTransferStatus::options()[$transfer->status?->value ?? $transfer->status] ?? '—',
                        'requested_by' => $transfer->requester?->name ?? '—',
                        'approved_by' => $transfer->approver?->name ?? '—',
                        '_quantity' => $quantity,
                        '_transfer_id' => $transfer->id,
                        '_status' => $transfer->status?->value ?? (string) $transfer->status,
                    ];
                });
        })->values();

        $approvedStatuses = [
            MaterialTransferStatus::Approved->value,
            MaterialTransferStatus::InTransit->value,
            MaterialTransferStatus::PartiallyReceived->value,
            MaterialTransferStatus::Received->value,
            MaterialTransferStatus::Completed->value,
        ];

        return [
            'columns' => [
                ['key' => 'transfer_number', 'label' => 'Transfer Number'],
                ['key' => 'transfer_date', 'label' => 'Transfer Date'],
                ['key' => 'source_project', 'label' => 'Source Project'],
                ['key' => 'source_site', 'label' => 'Source Site'],
                ['key' => 'source_store', 'label' => 'Source Store'],
                ['key' => 'destination_project', 'label' => 'Destination Project'],
                ['key' => 'destination_site', 'label' => 'Destination Site'],
                ['key' => 'destination_store', 'label' => 'Destination Store'],
                ['key' => 'material', 'label' => 'Material'],
                ['key' => 'quantity', 'label' => 'Quantity'],
                ['key' => 'unit', 'label' => 'Unit'],
                ['key' => 'status', 'label' => 'Status'],
                ['key' => 'requested_by', 'label' => 'Requested By'],
                ['key' => 'approved_by', 'label' => 'Approved By'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Transfers', 'value' => $rows->pluck('_transfer_id')->unique()->count()],
                ['label' => 'Pending Transfers', 'value' => $rows->whereIn('_status', [MaterialTransferStatus::Draft->value, MaterialTransferStatus::Pending->value])->pluck('_transfer_id')->unique()->count()],
                ['label' => 'Approved Transfers', 'value' => $rows->whereIn('_status', $approvedStatuses)->pluck('_transfer_id')->unique()->count()],
                ['label' => 'Total Transfer Quantity', 'value' => number_format((float) $rows->sum('_quantity'), 3)],
            ],
            'footer_totals' => [
                'Total Quantity' => number_format((float) $rows->sum('_quantity'), 3),
            ],
        ];
    }

    private function consumptionDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $before = $this->repository->inventoryTransactionsBefore($filters, $user, $filters->dateFrom);
        $during = $this->repository->inventoryTransactions($filters, $user);

        $rows = $during->groupBy(fn ($transaction) => implode(':', [
            $transaction->site_id,
            $transaction->store_id,
            $transaction->material_id,
        ]))->map(function (Collection $group, string $key) use ($before) {
            [$siteId, $storeId, $materialId] = explode(':', $key);
            $opening = round((float) $before->filter(fn ($t) => (int) $t->site_id === (int) $siteId && (int) $t->store_id === (int) $storeId && (int) $t->material_id === (int) $materialId)
                ->sum(fn ($t) => (float) $t->quantity_in - (float) $t->quantity_out), 3);
            $received = round((float) $group->filter(fn ($t) => in_array($t->transaction_type, [
                InventoryTransactionType::PurchaseReceipt,
                InventoryTransactionType::TransferReceipt,
                InventoryTransactionType::PositiveAdjustment,
                InventoryTransactionType::Correction,
            ], true))->sum('quantity_in'), 3);
            $consumed = round((float) $group->where('transaction_type', InventoryTransactionType::MaterialIssue)->sum('quantity_out'), 3);
            $returned = round((float) $group->where('transaction_type', InventoryTransactionType::MaterialReturn)->sum('quantity_in'), 3);
            $wastage = round((float) $group->filter(fn ($t) => in_array($t->transaction_type, [
                InventoryTransactionType::Damaged,
                InventoryTransactionType::Lost,
            ], true))->sum('quantity_out'), 3);
            $closing = round($opening + $received + $returned - $consumed - $wastage, 3);
            $first = $group->first();

            return [
                'project' => $first?->site?->project?->project_name ?? '—',
                'site' => $first?->site?->site_name ?? '—',
                'material' => $first?->material?->material_name ?? '—',
                'opening_qty' => number_format($opening, 3),
                'received_qty' => number_format($received, 3),
                'consumed_qty' => number_format($consumed, 3),
                'returned_qty' => number_format($returned, 3),
                'wastage_qty' => number_format($wastage, 3),
                'closing_qty' => number_format($closing, 3),
                'unit' => $first?->material?->unit?->name ?? '—',
                '_consumed_qty' => $consumed,
                '_returned_qty' => $returned,
                '_wastage_qty' => $wastage,
                '_closing_qty' => $closing,
            ];
        })->values();

        return [
            'columns' => [
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'material', 'label' => 'Material'],
                ['key' => 'opening_qty', 'label' => 'Opening Qty'],
                ['key' => 'received_qty', 'label' => 'Received Qty'],
                ['key' => 'consumed_qty', 'label' => 'Consumed Qty'],
                ['key' => 'returned_qty', 'label' => 'Returned Qty'],
                ['key' => 'wastage_qty', 'label' => 'Wastage Qty'],
                ['key' => 'closing_qty', 'label' => 'Closing Qty'],
                ['key' => 'unit', 'label' => 'Unit'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Consumed Qty', 'value' => number_format((float) $rows->sum('_consumed_qty'), 3)],
                ['label' => 'Total Returned Qty', 'value' => number_format((float) $rows->sum('_returned_qty'), 3)],
                ['label' => 'Total Wastage Qty', 'value' => number_format((float) $rows->sum('_wastage_qty'), 3)],
                ['label' => 'Total Closing Qty', 'value' => number_format((float) $rows->sum('_closing_qty'), 3)],
            ],
            'footer_totals' => [
                'Total Consumed Qty' => number_format((float) $rows->sum('_consumed_qty'), 3),
                'Total Wastage Qty' => number_format((float) $rows->sum('_wastage_qty'), 3),
                'Total Closing Qty' => number_format((float) $rows->sum('_closing_qty'), 3),
            ],
        ];
    }

    private function wastageDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $rows = $this->repository->inventoryTransactions($filters, $user)
            ->filter(fn ($t) => in_array($t->transaction_type, [InventoryTransactionType::Damaged, InventoryTransactionType::Lost], true))
            ->map(function ($transaction) {
                $status = $transaction->approved_at ? 'Approved' : 'Pending';

                return [
                    'wastage_date' => optional($transaction->transaction_date)->format('Y-m-d') ?? '—',
                    'project' => $transaction->site?->project?->project_name ?? '—',
                    'site' => $transaction->site?->site_name ?? '—',
                    'store' => $transaction->store?->store_name ?? '—',
                    'material' => $transaction->material?->material_name ?? '—',
                    'quantity' => number_format((float) $transaction->quantity_out, 3),
                    'unit' => $transaction->material?->unit?->name ?? '—',
                    'wastage_reason' => $transaction->reason ?? '—',
                    'status' => $status,
                    'reported_by' => $transaction->creator?->name ?? '—',
                    'approved_by' => $transaction->approver?->name ?? '—',
                    '_quantity' => (float) $transaction->quantity_out,
                    '_approved' => (bool) $transaction->approved_at,
                ];
            })->values();

        return [
            'columns' => [
                ['key' => 'wastage_date', 'label' => 'Wastage Date'],
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'store', 'label' => 'Store'],
                ['key' => 'material', 'label' => 'Material'],
                ['key' => 'quantity', 'label' => 'Quantity'],
                ['key' => 'unit', 'label' => 'Unit'],
                ['key' => 'wastage_reason', 'label' => 'Wastage Reason'],
                ['key' => 'status', 'label' => 'Status'],
                ['key' => 'reported_by', 'label' => 'Reported By'],
                ['key' => 'approved_by', 'label' => 'Approved By'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Wastage Records', 'value' => $rows->count()],
                ['label' => 'Total Wastage Quantity', 'value' => number_format((float) $rows->sum('_quantity'), 3)],
                ['label' => 'Pending Wastage', 'value' => $rows->where('_approved', false)->count()],
                ['label' => 'Approved Wastage', 'value' => $rows->where('_approved', true)->count()],
            ],
            'footer_totals' => [
                'Total Wastage Quantity' => number_format((float) $rows->sum('_quantity'), 3),
            ],
        ];
    }

    private function adjustmentDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $adjustments = $this->repository->stockAdjustments($filters, $user);
        $rows = $adjustments->flatMap(function ($adjustment) use ($filters) {
            return $adjustment->items
                ->when($filters->materialId, fn (Collection $items) => $items->where('material_id', $filters->materialId))
                ->when($filters->adjustmentType, function (Collection $items) use ($filters) {
                    return $items->filter(fn ($item) => $filters->adjustmentType === 'positive'
                        ? (float) $item->difference_quantity > 0
                        : (float) $item->difference_quantity < 0);
                })
                ->map(function ($item) use ($adjustment) {
                    $difference = (float) $item->difference_quantity;

                    return [
                        'adjustment_date' => optional($adjustment->adjustment_date)->format('Y-m-d') ?? '—',
                        'project' => $adjustment->site?->project?->project_name ?? '—',
                        'site' => $adjustment->site?->site_name ?? '—',
                        'store' => $adjustment->store?->store_name ?? '—',
                        'material' => $item->material?->material_name ?? '—',
                        'previous_qty' => number_format((float) $item->system_quantity, 3),
                        'adjusted_qty' => number_format((float) $item->counted_quantity, 3),
                        'difference' => number_format($difference, 3),
                        'adjustment_type' => $difference >= 0 ? 'Positive' : 'Negative',
                        'adjustment_reason' => $item->reason ?: ($adjustment->reason ?? '—'),
                        'status' => \App\Enums\ApprovalDecision::options()[$adjustment->status?->value ?? $adjustment->status] ?? '—',
                        'prepared_by' => $adjustment->requester?->name ?? '—',
                        'approved_by' => $adjustment->approver?->name ?? '—',
                        '_difference' => $difference,
                    ];
                });
        })->values();

        return [
            'columns' => [
                ['key' => 'adjustment_date', 'label' => 'Adjustment Date'],
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'store', 'label' => 'Store'],
                ['key' => 'material', 'label' => 'Material'],
                ['key' => 'previous_qty', 'label' => 'Previous Qty'],
                ['key' => 'adjusted_qty', 'label' => 'Adjusted Qty'],
                ['key' => 'difference', 'label' => 'Difference'],
                ['key' => 'adjustment_type', 'label' => 'Adjustment Type'],
                ['key' => 'adjustment_reason', 'label' => 'Adjustment Reason'],
                ['key' => 'status', 'label' => 'Status'],
                ['key' => 'prepared_by', 'label' => 'Prepared By'],
                ['key' => 'approved_by', 'label' => 'Approved By'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Adjustments', 'value' => $rows->count()],
                ['label' => 'Positive Adjustments', 'value' => $rows->filter(fn (array $row) => $row['_difference'] > 0)->count()],
                ['label' => 'Negative Adjustments', 'value' => $rows->filter(fn (array $row) => $row['_difference'] < 0)->count()],
                ['label' => 'Net Adjustment Qty', 'value' => number_format((float) $rows->sum('_difference'), 3)],
            ],
            'footer_totals' => [
                'Total Difference' => number_format((float) $rows->sum('_difference'), 3),
            ],
        ];
    }

    private function valuationDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $valuationDate = $filters->valuationDate ?? ($filters->dateTo ?? now()->toDateString());
        $base = $this->stockDataset(new MaterialReportFilterDTO(
            projectId: $filters->projectId,
            siteId: $filters->siteId,
            storeId: $filters->storeId,
            materialCategoryId: $filters->materialCategoryId,
            materialId: $filters->materialId,
            supplierId: $filters->supplierId,
            sourceProjectId: $filters->sourceProjectId,
            sourceSiteId: $filters->sourceSiteId,
            sourceStoreId: $filters->sourceStoreId,
            destinationProjectId: $filters->destinationProjectId,
            destinationSiteId: $filters->destinationSiteId,
            destinationStoreId: $filters->destinationStoreId,
            status: $filters->status,
            adjustmentType: $filters->adjustmentType,
            movementType: $filters->movementType,
            dateFrom: $filters->dateFrom,
            dateTo: $filters->dateTo,
            stockDate: $valuationDate,
            valuationDate: $valuationDate,
        ), $user);

        $rows = collect($base['rows'])->map(function (array $row) {
            return [
                'project' => $row['project'],
                'site' => $row['site'],
                'store' => $row['store'],
                'material_code' => $row['material_code'],
                'material' => $row['material_name'],
                'category' => $row['category'],
                'current_stock' => $row['closing_stock'],
                'unit' => $row['unit'],
                'average_cost' => $row['average_cost'],
                'inventory_value' => $row['current_stock_value'],
                '_current_stock' => $row['_closing_stock'],
                '_inventory_value' => $row['_current_stock_value'],
            ];
        })->values();

        return [
            'columns' => [
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'store', 'label' => 'Store'],
                ['key' => 'material', 'label' => 'Material'],
                ['key' => 'category', 'label' => 'Category'],
                ['key' => 'current_stock', 'label' => 'Current Stock'],
                ['key' => 'unit', 'label' => 'Unit'],
                ['key' => 'average_cost', 'label' => 'Average Cost'],
                ['key' => 'inventory_value', 'label' => 'Inventory Value'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Materials', 'value' => $rows->count()],
                ['label' => 'Total Stock Quantity', 'value' => number_format((float) $rows->sum('_current_stock'), 3)],
                ['label' => 'Total Inventory Value', 'value' => number_format((float) $rows->sum('_inventory_value'), 2)],
            ],
            'footer_totals' => [
                'Total Inventory Value' => number_format((float) $rows->sum('_inventory_value'), 2),
            ],
        ];
    }

    private function ledgerDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $openingTransactions = $this->repository->inventoryTransactionsBefore($filters, $user, $filters->dateFrom);
        $openingBalance = round((float) $openingTransactions->sum(fn ($t) => (float) $t->quantity_in - (float) $t->quantity_out), 3);
        $running = $openingBalance;
        $transactions = $this->repository->inventoryTransactions($filters, $user)->sortBy(['transaction_date', 'id'])->values();
        $rows = $transactions->map(function ($transaction) use (&$running) {
            $running += (float) $transaction->quantity_in - (float) $transaction->quantity_out;

            return [
                'date' => optional($transaction->transaction_date)->format('Y-m-d H:i') ?? '—',
                'transaction_type' => InventoryTransactionType::options()[$transaction->transaction_type?->value ?? $transaction->transaction_type] ?? '—',
                'reference_number' => $transaction->transaction_number ?: '—',
                'project' => $transaction->site?->project?->project_name ?? '—',
                'site' => $transaction->site?->site_name ?? '—',
                'store' => $transaction->store?->store_name ?? '—',
                'in_qty' => number_format((float) $transaction->quantity_in, 3),
                'out_qty' => number_format((float) $transaction->quantity_out, 3),
                'running_balance' => number_format($running, 3),
                'user' => $transaction->creator?->name ?? '—',
                '_in_qty' => (float) $transaction->quantity_in,
                '_out_qty' => (float) $transaction->quantity_out,
            ];
        });

        return [
            'columns' => [
                ['key' => 'date', 'label' => 'Date'],
                ['key' => 'transaction_type', 'label' => 'Transaction Type'],
                ['key' => 'reference_number', 'label' => 'Reference Number'],
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'store', 'label' => 'Store'],
                ['key' => 'in_qty', 'label' => 'In Qty'],
                ['key' => 'out_qty', 'label' => 'Out Qty'],
                ['key' => 'running_balance', 'label' => 'Running Balance'],
                ['key' => 'user', 'label' => 'User'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Opening Balance', 'value' => number_format($openingBalance, 3)],
                ['label' => 'Total In Qty', 'value' => number_format((float) $rows->sum('_in_qty'), 3)],
                ['label' => 'Total Out Qty', 'value' => number_format((float) $rows->sum('_out_qty'), 3)],
                ['label' => 'Closing Balance', 'value' => number_format($openingBalance + (float) $rows->sum('_in_qty') - (float) $rows->sum('_out_qty'), 3)],
            ],
            'footer_totals' => [
                'Total In Qty' => number_format((float) $rows->sum('_in_qty'), 3),
                'Total Out Qty' => number_format((float) $rows->sum('_out_qty'), 3),
                'Closing Balance' => number_format($openingBalance + (float) $rows->sum('_in_qty') - (float) $rows->sum('_out_qty'), 3),
            ],
        ];
    }

    private function movementDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $rows = $this->repository->inventoryTransactions($filters, $user)
            ->filter(function ($transaction) use ($filters) {
                if (! $filters->movementType) {
                    return true;
                }

                return match ($filters->movementType) {
                    'receipt' => $transaction->transaction_type === InventoryTransactionType::PurchaseReceipt,
                    'issue' => $transaction->transaction_type === InventoryTransactionType::MaterialIssue,
                    'return' => $transaction->transaction_type === InventoryTransactionType::MaterialReturn,
                    'transfer_in' => $transaction->transaction_type === InventoryTransactionType::TransferReceipt,
                    'transfer_out' => $transaction->transaction_type === InventoryTransactionType::TransferDispatch,
                    'adjustment' => in_array($transaction->transaction_type, [
                        InventoryTransactionType::PositiveAdjustment,
                        InventoryTransactionType::NegativeAdjustment,
                        InventoryTransactionType::Correction,
                    ], true),
                    'wastage' => in_array($transaction->transaction_type, [InventoryTransactionType::Damaged, InventoryTransactionType::Lost], true),
                    default => true,
                };
            })
            ->map(function ($transaction) {
                $quantity = max((float) $transaction->quantity_in, (float) $transaction->quantity_out);
                $isIn = (float) $transaction->quantity_in > 0;
                $isAdjustment = in_array($transaction->transaction_type, [
                    InventoryTransactionType::PositiveAdjustment,
                    InventoryTransactionType::NegativeAdjustment,
                    InventoryTransactionType::Correction,
                ], true);

                return [
                    'date' => optional($transaction->transaction_date)->format('Y-m-d H:i') ?? '—',
                    'transaction_type' => InventoryTransactionType::options()[$transaction->transaction_type?->value ?? $transaction->transaction_type] ?? '—',
                    'reference_number' => $transaction->transaction_number ?: '—',
                    'project' => $transaction->site?->project?->project_name ?? '—',
                    'site' => $transaction->site?->site_name ?? '—',
                    'store' => $transaction->store?->store_name ?? '—',
                    'material' => $transaction->material?->material_name ?? '—',
                    'quantity' => number_format($quantity, 3),
                    'unit' => $transaction->material?->unit?->name ?? '—',
                    'status' => $transaction->approved_at ? 'Approved' : 'Pending',
                    'user' => $transaction->creator?->name ?? '—',
                    '_is_in' => $isIn,
                    '_is_out' => ! $isIn,
                    '_is_adjustment' => $isAdjustment,
                ];
            })->values();

        return [
            'columns' => [
                ['key' => 'date', 'label' => 'Date'],
                ['key' => 'transaction_type', 'label' => 'Transaction Type'],
                ['key' => 'reference_number', 'label' => 'Reference Number'],
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'store', 'label' => 'Store'],
                ['key' => 'material', 'label' => 'Material'],
                ['key' => 'quantity', 'label' => 'Quantity'],
                ['key' => 'unit', 'label' => 'Unit'],
                ['key' => 'status', 'label' => 'Status'],
                ['key' => 'user', 'label' => 'User'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Movements', 'value' => $rows->count()],
                ['label' => 'Total In Movements', 'value' => $rows->where('_is_in', true)->count()],
                ['label' => 'Total Out Movements', 'value' => $rows->where('_is_out', true)->count()],
                ['label' => 'Total Adjustment Movements', 'value' => $rows->where('_is_adjustment', true)->count()],
            ],
            'footer_totals' => [
                'Total Movements' => $rows->count(),
            ],
        ];
    }

    private function materialCostDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $valuation = $this->valuationDataset($filters, $user);
        $rows = collect($valuation['rows'])->map(function (array $row) {
            return [
                'project' => $row['project'],
                'site' => $row['site'],
                'store' => $row['store'],
                'material_code' => $row['material_code'],
                'material_name' => $row['material'],
                'category' => $row['category'],
                'quantity' => $row['current_stock'],
                'unit' => $row['unit'],
                'average_unit_cost' => $row['average_cost'],
                'total_cost' => $row['inventory_value'],
                '_quantity' => $row['_current_stock'],
                '_total_cost' => $row['_inventory_value'],
                '_average_unit_cost' => (float) str_replace(',', '', $row['average_cost']),
            ];
        })->values();

        return [
            'columns' => [
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site', 'label' => 'Site'],
                ['key' => 'store', 'label' => 'Store'],
                ['key' => 'material_code', 'label' => 'Material Code'],
                ['key' => 'material_name', 'label' => 'Material Name'],
                ['key' => 'category', 'label' => 'Category'],
                ['key' => 'quantity', 'label' => 'Quantity'],
                ['key' => 'unit', 'label' => 'Unit'],
                ['key' => 'average_unit_cost', 'label' => 'Average Unit Cost'],
                ['key' => 'total_cost', 'label' => 'Total Cost'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Materials', 'value' => $rows->count()],
                ['label' => 'Total Quantity', 'value' => number_format((float) $rows->sum('_quantity'), 3)],
                ['label' => 'Grand Total Cost', 'value' => number_format((float) $rows->sum('_total_cost'), 2)],
                ['label' => 'Average Cost', 'value' => number_format((float) $rows->avg('_average_unit_cost'), 4)],
            ],
            'footer_totals' => [
                'Grand Total Cost' => number_format((float) $rows->sum('_total_cost'), 2),
            ],
        ];
    }

    private function siteMaterialCostDataset(MaterialReportFilterDTO $filters, $user): array
    {
        $transactions = $this->repository->inventoryTransactions($filters, $user);
        $stocks = $this->repository->siteStocks($filters, $user);
        $rows = $transactions->groupBy('site_id')->map(function (Collection $group, int $siteId) use ($stocks) {
            $site = $group->first()?->site;
            $inventoryValue = (float) $stocks->where('site_id', $siteId)->sum(fn ($stock) => (float) $stock->quantity_on_hand * (float) $stock->average_cost);
            $receiptCost = (float) $group->where('transaction_type', InventoryTransactionType::PurchaseReceipt)->sum('total_cost');
            $issueCost = (float) $group->where('transaction_type', InventoryTransactionType::MaterialIssue)->sum('total_cost');
            $returnCost = (float) $group->where('transaction_type', InventoryTransactionType::MaterialReturn)->sum('total_cost');
            $consumptionCost = $issueCost - $returnCost;
            $wastageCost = (float) $group->filter(fn ($transaction) => in_array($transaction->transaction_type, [InventoryTransactionType::Damaged, InventoryTransactionType::Lost], true))->sum('total_cost');
            $totalMaterialCost = $receiptCost + $consumptionCost + $wastageCost + $inventoryValue;

            return [
                'project' => $site?->project?->project_name ?? '—',
                'site_name' => $site?->site_name ?? '—',
                'total_receipt_cost' => number_format($receiptCost, 2),
                'total_issue_cost' => number_format($issueCost, 2),
                'total_consumption_cost' => number_format($consumptionCost, 2),
                'total_wastage_cost' => number_format($wastageCost, 2),
                'current_inventory_value' => number_format($inventoryValue, 2),
                'total_material_cost' => number_format($totalMaterialCost, 2),
                '_total_receipt_cost' => $receiptCost,
                '_total_consumption_cost' => $consumptionCost,
                '_current_inventory_value' => $inventoryValue,
                '_total_material_cost' => $totalMaterialCost,
            ];
        })->values();

        return [
            'columns' => [
                ['key' => 'project', 'label' => 'Project'],
                ['key' => 'site_name', 'label' => 'Site Name'],
                ['key' => 'total_receipt_cost', 'label' => 'Total Receipt Cost'],
                ['key' => 'total_issue_cost', 'label' => 'Total Issue Cost'],
                ['key' => 'total_consumption_cost', 'label' => 'Total Consumption Cost'],
                ['key' => 'total_wastage_cost', 'label' => 'Total Wastage Cost'],
                ['key' => 'current_inventory_value', 'label' => 'Current Inventory Value'],
                ['key' => 'total_material_cost', 'label' => 'Total Material Cost'],
            ],
            'rows' => $rows->all(),
            'cards' => [
                ['label' => 'Total Sites', 'value' => $rows->count()],
                ['label' => 'Total Receipt Cost', 'value' => number_format((float) $rows->sum('_total_receipt_cost'), 2)],
                ['label' => 'Total Consumption Cost', 'value' => number_format((float) $rows->sum('_total_consumption_cost'), 2)],
                ['label' => 'Current Inventory Value', 'value' => number_format((float) $rows->sum('_current_inventory_value'), 2)],
                ['label' => 'Grand Total Material Cost', 'value' => number_format((float) $rows->sum('_total_material_cost'), 2)],
            ],
            'footer_totals' => [
                'Grand Total Receipt Cost' => number_format((float) $rows->sum('_total_receipt_cost'), 2),
                'Grand Total Consumption Cost' => number_format((float) $rows->sum('_total_consumption_cost'), 2),
                'Grand Total Inventory Value' => number_format((float) $rows->sum('_current_inventory_value'), 2),
                'Grand Total Material Cost' => number_format((float) $rows->sum('_total_material_cost'), 2),
            ],
        ];
    }
}
