<?php

namespace App\DataTables;

use App\Models\ApprovalWorkflow;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\ProgressReport;
use App\Models\PurchaseReorderRequest;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ApprovalWorkflowDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('workflow_summary', fn (ApprovalWorkflow $workflow): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($workflow->name).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($workflow->code).'</div>'
            ))
            ->addColumn('applies_to', fn (ApprovalWorkflow $workflow): string => e($this->resolveAppliestoLabel($workflow->applies_to_type)))
            ->addColumn('steps_total', fn (ApprovalWorkflow $workflow): string => (string) $workflow->steps_count)
            ->addColumn('requests_total', fn (ApprovalWorkflow $workflow): string => (string) $workflow->requests_count)
            ->addColumn('self_approval', fn (ApprovalWorkflow $workflow): string => e($workflow->allow_self_approval ? __('Allowed') : __('Blocked')))
            ->addColumn('status_badge', fn (ApprovalWorkflow $workflow): string => $this->statusBadge($workflow->is_active))
            ->addColumn('actions', fn (ApprovalWorkflow $workflow): string => auth()->user()?->can('admin.approvals.workflows.update')
                ? '<a href="'.e(route('admin.approvals.workflows.edit', $workflow)).'" class="text-[#F59E0B] font-medium">'.e(__('Edit')).'</a>'
                : '—')
            ->rawColumns(['workflow_summary', 'status_badge', 'actions']);
    }

    public function query(ApprovalWorkflow $model)
    {
        return $model->newQuery()
            ->withCount(['steps', 'requests'])
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('applies_to_type', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_active') !== '', fn ($query) => $query->where('is_active', $this->booleanInput('filter_active')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('ApprovalWorkflowsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.approvals.workflows.index'),
                'data' => 'function(d) {
                    const filters = window.approvalWorkflowFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_active = filters.active || "";
                }',
            ])
            ->parameters($this->parameters(__('No approval workflows found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('workflow_summary')->title(__('Workflow'))->orderable(false)->searchable(false),
            Column::computed('applies_to')->title(__('Applies To'))->orderable(false)->searchable(false),
            Column::computed('steps_total')->title(__('Steps'))->orderable(false)->searchable(false),
            Column::computed('requests_total')->title(__('Requests'))->orderable(false)->searchable(false),
            Column::computed('self_approval')->title(__('Self Approval'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function resolveAppliestoLabel(?string $class): string
    {
        return match ($class) {
            MaterialTransfer::class          => __('Material Transfer'),
            MaterialIssueRequest::class      => __('Material Issue Request'),
            PurchaseReorderRequest::class    => __('Purchase Reorder Request'),
            ProgressReport::class            => __('Progress Report'),
            EquipmentMovement::class         => __('Equipment Movement'),
            EquipmentMaintenanceRecord::class => __('Equipment Maintenance Record'),
            default                          => $class ?? '—',
        };
    }

    private function statusBadge(bool $isActive): string
    {
        return $isActive
            ? '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold bg-[#ECFDF5] text-[#059669]">'.e(__('Active')).'</span>'
            : '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold bg-[#FEF2F2] text-[#DC2626]">'.e(__('Inactive')).'</span>';
    }

    private function parameters(string $emptyTable): array
    {
        return [
            'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
            'language' => [
                'lengthMenu' => 'Show _MENU_ entries',
                'search' => '',
                'searchPlaceholder' => 'Search...',
                'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                'infoEmpty' => 'No entries to show',
                'infoFiltered' => '(filtered from _MAX_ total entries)',
                'emptyTable' => $emptyTable,
                'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
            ],
            'responsive' => true,
            'autoWidth' => false,
            'order' => [],
        ];
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? trim((string) $value) : '';
    }

    private function booleanInput(string $key): bool
    {
        return filter_var(request()->input($key), FILTER_VALIDATE_BOOLEAN);
    }
}
