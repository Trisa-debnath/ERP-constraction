<?php

namespace App\Http\Controllers\Backend\Reports;

use App\Http\Controllers\Controller;
use App\Models\SubcontractorContract;
use App\Modules\Subcontractors\Services\SubcontractorStatementService;

class SubcontractorSummaryReportController extends Controller
{
    public function __construct(private readonly SubcontractorStatementService $statementService) {}

    public function index()
    {
        $contracts = SubcontractorContract::query()->with(['subcontractor', 'site'])->orderByDesc('id')->get();

        $rows = $contracts->map(fn (SubcontractorContract $contract) => [
            'contract' => $contract,
            'statement' => $this->statementService->forContract($contract),
        ]);

        $totals = [
            'contract_value' => (float) $rows->sum(fn ($r) => $r['statement']['contract_value']),
            'total_certified' => (float) $rows->sum(fn ($r) => $r['statement']['total_certified']),
            'total_paid' => (float) $rows->sum(fn ($r) => $r['statement']['total_paid']),
            'retention_held' => (float) $rows->sum(fn ($r) => $r['statement']['retention_held']),
            'total_withheld' => (float) $rows->sum(fn ($r) => $r['statement']['total_withheld']),
            'outstanding' => (float) $rows->sum(fn ($r) => $r['statement']['outstanding']),
        ];

        return view('admin.reports.subcontractor-summary.index', compact('rows', 'totals'));
    }
}
