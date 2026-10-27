<?php

namespace App\Http\Controllers\Backend\Reports;

use App\DataTables\MaterialReports\AdjustmentReportDataTable;
use App\DataTables\MaterialReports\ConsumptionReportDataTable;
use App\DataTables\MaterialReports\IssueReportDataTable;
use App\DataTables\MaterialReports\MaterialCostReportDataTable;
use App\DataTables\MaterialReports\MaterialLedgerReportDataTable;
use App\DataTables\MaterialReports\MaterialMovementReportDataTable;
use App\DataTables\MaterialReports\ReceiptReportDataTable;
use App\DataTables\MaterialReports\SiteMaterialCostReportDataTable;
use App\DataTables\MaterialReports\StockReportDataTable;
use App\DataTables\MaterialReports\TransferReportDataTable;
use App\DataTables\MaterialReports\ValuationReportDataTable;
use App\DataTables\MaterialReports\WastageReportDataTable;
use App\Enums\MaterialReportType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Reports\Inventory\AdjustmentReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\ConsumptionReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\IssueReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\MaterialCostReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\MaterialLedgerReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\MaterialMovementReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\ReceiptReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\SiteMaterialCostReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\StockReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\TransferReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\ValuationReportRequest;
use App\Http\Requests\Backend\Reports\Inventory\WastageReportRequest;
use App\Modules\Reporting\Services\MaterialReportService;
use Illuminate\Contracts\View\View;

class InventoryReportController extends Controller
{
    public function __construct(
        private readonly MaterialReportService $materialReportService,
    ) {}

    public function index(): View
    {
        return view('admin.reports.inventory.index', [
            'reports' => $this->materialReportService->overview(),
        ]);
    }

    public function stock(StockReportRequest $request, StockReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::Stock, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function materialCost(MaterialCostReportRequest $request, MaterialCostReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::MaterialCost, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function siteMaterialCost(SiteMaterialCostReportRequest $request, SiteMaterialCostReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::SiteMaterialCost, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function receipts(ReceiptReportRequest $request, ReceiptReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::Receipts, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function issues(IssueReportRequest $request, IssueReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::Issues, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function transfers(TransferReportRequest $request, TransferReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::Transfers, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function consumption(ConsumptionReportRequest $request, ConsumptionReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::Consumption, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function wastage(WastageReportRequest $request, WastageReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::Wastage, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function adjustments(AdjustmentReportRequest $request, AdjustmentReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::Adjustments, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function valuation(ValuationReportRequest $request, ValuationReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::Valuation, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function materialLedger(MaterialLedgerReportRequest $request, MaterialLedgerReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::MaterialLedger, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function materialMovement(MaterialMovementReportRequest $request, MaterialMovementReportDataTable $dataTable)
    {
        return $this->renderReport(MaterialReportType::MaterialMovement, $request->validated(), $request->ajax(), $dataTable, $request->user());
    }

    public function stockPrint(StockReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::Stock, $request->validated(), $request->user());
    }

    public function materialCostPrint(MaterialCostReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::MaterialCost, $request->validated(), $request->user());
    }

    public function siteMaterialCostPrint(SiteMaterialCostReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::SiteMaterialCost, $request->validated(), $request->user());
    }

    public function receiptsPrint(ReceiptReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::Receipts, $request->validated(), $request->user());
    }

    public function issuesPrint(IssueReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::Issues, $request->validated(), $request->user());
    }

    public function transfersPrint(TransferReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::Transfers, $request->validated(), $request->user());
    }

    public function consumptionPrint(ConsumptionReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::Consumption, $request->validated(), $request->user());
    }

    public function wastagePrint(WastageReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::Wastage, $request->validated(), $request->user());
    }

    public function adjustmentsPrint(AdjustmentReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::Adjustments, $request->validated(), $request->user());
    }

    public function valuationPrint(ValuationReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::Valuation, $request->validated(), $request->user());
    }

    public function materialLedgerPrint(MaterialLedgerReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::MaterialLedger, $request->validated(), $request->user());
    }

    public function materialMovementPrint(MaterialMovementReportRequest $request): View
    {
        return $this->printReport(MaterialReportType::MaterialMovement, $request->validated(), $request->user());
    }

    private function renderReport(MaterialReportType $type, array $validated, bool $isAjax, $dataTable, $user)
    {
        if ($isAjax) {
            return $dataTable->ajax();
        }

        $report = $this->materialReportService->build($type, $validated, $user);

        return $dataTable->render('admin.reports.inventory.report-page', [
            'reportType' => $type,
            'report' => $report,
            'filters' => $report['filters'],
            'summaryCards' => $report['summaryCards'],
            'footerTotals' => $report['footerTotals'],
            'filterOptions' => $report['filterOptions'],
            'recentExports' => $report['recentExports'],
        ]);
    }

    private function printReport(MaterialReportType $type, array $validated, $user): View
    {
        return view('admin.reports.inventory.print', [
            'reportType' => $type,
            'report' => $this->materialReportService->build($type, $validated, $user),
            'generatedBy' => $user,
        ]);
    }
}
