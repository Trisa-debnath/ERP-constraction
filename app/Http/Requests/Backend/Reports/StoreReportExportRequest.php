<?php

namespace App\Http\Requests\Backend\Reports;

use App\Enums\ReportExportFormat;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreReportExportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        $reportType = (string) $this->input('report_type');
        $user = $this->user();

        if (blank($reportType) || ! $user) {
            return false;
        }

        if (str_starts_with($reportType, 'inventory_')) {
            $permission = 'admin.reports.inventory.'.str_replace('_', '-', str_replace('inventory_', '', $reportType)).'.export';

            return $user->isSuperAdministrator() || $user->can($permission);
        }

        if (in_array($reportType, ['occupancy', 'occupancy_site_breakdown'], true)) {
            return $user->isSuperAdministrator() || $user->can('admin.occupancy.reports.site-breakdown.index');
        }

        if ($reportType === 'occupancy_allocation_history') {
            return $user->isSuperAdministrator() || $user->can('admin.occupancy.reports.allocation-history.index');
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'report_type' => ['required', Rule::in([
                'project_site',
                'project_site_dashboard_overview',
                'project_site_project_breakdown',
                'project_site_site_breakdown',
                'project_site_cost_summary',
                'project_site_delayed_sites',
                'inventory',
                'attendance',
                'occupancy',
                'occupancy_site_breakdown',
                'occupancy_allocation_history',
                'equipment',
                'inventory_stock',
                'inventory_material_cost',
                'inventory_site_material_cost',
                'inventory_receipts',
                'inventory_issues',
                'inventory_transfers',
                'inventory_consumption',
                'inventory_wastage',
                'inventory_adjustments',
                'inventory_valuation',
                'inventory_material_ledger',
                'inventory_material_movement',
            ])],
            'format' => ['required', new Enum(ReportExportFormat::class)],
            'filters' => ['nullable', 'array'],
            'filters.*' => ['nullable'],
        ];
    }
}
