<?php

namespace App\Http\Controllers\Backend\Reports;

use App\Http\Controllers\Controller;
use App\Modules\Reporting\Services\ProjectCostForecastService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectCostForecastReportController extends Controller
{
    public function __construct(
        private readonly ProjectCostForecastService $forecastService,
    ) {}

    /**
     * Display the Cost Overrun Prediction & Material Waste Intelligence report page.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'project_id' => ['nullable', 'integer'],
            'site_id' => ['nullable', 'integer'],
            'site_manager_id' => ['nullable', 'integer'],
            'risk_level' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'tab' => ['nullable', 'string', 'in:cost_forecast,material_waste'],
        ]);

        if ($request->boolean('print')) {
            return $this->print($request);
        }

        $reportData = $this->forecastService->build($filters, $request->user());

        return view('admin.reports.cost-forecast.index', array_merge($reportData, [
            'activeTab' => $filters['tab'] ?? 'cost_forecast',
        ]));
    }

    /**
     * Print preview for the Cost Overrun Prediction report.
     */
    public function print(Request $request): View
    {
        $filters = $request->validate([
            'project_id' => ['nullable', 'integer'],
            'site_id' => ['nullable', 'integer'],
            'site_manager_id' => ['nullable', 'integer'],
            'risk_level' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'tab' => ['nullable', 'string', 'in:cost_forecast,material_waste'],
        ]);

        $reportData = $this->forecastService->build($filters, $request->user());

        return view('admin.reports.cost-forecast.print', array_merge($reportData, [
            'generatedBy' => $request->user(),
            'activeTab' => $filters['tab'] ?? 'cost_forecast',
        ]));
    }
}
