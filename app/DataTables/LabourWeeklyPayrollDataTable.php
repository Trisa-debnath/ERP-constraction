<?php

namespace App\DataTables;

use App\Models\LabourWeeklyPayroll;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LabourWeeklyPayrollDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('payroll', fn (LabourWeeklyPayroll $p): string => $this->payrollColumn($p))
            ->addColumn('site_text', fn (LabourWeeklyPayroll $p): string => e($p->site?->site_name ?: '—'))
            ->addColumn('week_text', fn (LabourWeeklyPayroll $p): string => e(optional($p->week_start)->format('d M').' → '.optional($p->week_end)->format('d M Y')))
            ->addColumn('total_text', fn (LabourWeeklyPayroll $p): string => number_format((float) $p->total_amount, 2))
            ->addColumn('status_badge', fn (LabourWeeklyPayroll $p): string => $this->statusBadge($p->status?->value ?? $p->status))
            ->addColumn('actions', fn (LabourWeeklyPayroll $p): string => $this->actions($p))
            ->rawColumns(['payroll', 'status_badge', 'actions']);
    }

    public function query(LabourWeeklyPayroll $model)
    {
        return $model->newQuery()
            ->with('site')
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');
                $query->where('payroll_number', 'like', "%{$search}%")
                    ->orWhereHas('site', fn ($q) => $q->where('site_name', 'like', "%{$search}%"));
            })
            ->latest('week_start');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('LabourPayrollTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.labour.payrolls.index'),
                'data' => 'function(d) {
                    const filters = window.labourPayrollFilters || {};
                    d.filter_search = filters.search || "";
                }',
            ])
            ->parameters($this->parameters(__('No payrolls found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('payroll')->title(__('Payroll'))->orderable(false)->searchable(false),
            Column::computed('site_text')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('week_text')->title(__('Week'))->orderable(false)->searchable(false),
            Column::computed('total_text')->title(__('Total'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function payrollColumn(LabourWeeklyPayroll $p): string
    {
        return new HtmlString('<div class="font-semibold text-[#0F172A]">'.e($p->payroll_number).'</div>');
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'finalized' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'generated' => ['bg-[#EFF6FF]', 'text-[#2563EB]'],
            default => ['bg-[#FFFBEB]', 'text-[#D97706]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e(ucwords((string) $status)).'</span>';
    }

    private function actions(LabourWeeklyPayroll $p): string
    {
        if (! auth()->user()?->can('admin.labour.payrolls.show')) {
            return '—';
        }

        return '<a href="'.e(route('admin.labour.payrolls.show', $p)).'" class="text-[#0EA5E9] font-medium">'.e(__('View')).'</a>';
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
}
