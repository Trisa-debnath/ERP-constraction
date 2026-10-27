<?php

namespace App\Http\Controllers\Backend\Reports;

use App\Http\Controllers\Controller;
use App\Models\LabourWeeklyPayroll;

class LabourSummaryReportController extends Controller
{
    public function index()
    {
        $payrolls = LabourWeeklyPayroll::query()
            ->with(['site'])
            ->withCount('lines')
            ->orderByDesc('week_start')
            ->limit(100)
            ->get();

        $totals = [
            'payrolls' => $payrolls->count(),
            'total_amount' => (float) $payrolls->sum('total_amount'),
            'total_lines' => (int) $payrolls->sum('lines_count'),
        ];

        return view('admin.reports.labour-summary.index', compact('payrolls', 'totals'));
    }
}
