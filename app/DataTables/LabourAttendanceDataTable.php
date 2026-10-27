<?php

namespace App\DataTables;

use App\Models\LabourAttendance;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LabourAttendanceDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('labour_text', fn (LabourAttendance $a): string => e($a->labourer?->name ?: '—'))
            ->addColumn('site_text', fn (LabourAttendance $a): string => e($a->site?->site_name ?: '—'))
            ->addColumn('date_text', fn (LabourAttendance $a): string => e(optional($a->work_date)->format('D, d M Y') ?: '—'))
            ->addColumn('present_text', fn (LabourAttendance $a): string => $a->present ? __('Present') : __('Absent'))
            ->addColumn('day_text', fn (LabourAttendance $a): string => number_format((float) $a->day_value, 2))
            ->rawColumns([]);
    }

    public function query(LabourAttendance $model)
    {
        return $model->newQuery()
            ->with(['labourer', 'site'])
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');
                $query->whereHas('labourer', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('labour_code', 'like', "%{$search}%"));
            })
            ->latest('work_date');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('LabourAttendanceTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.labour.attendances.index'),
                'data' => 'function(d) {
                    const filters = window.labourAttendanceFilters || {};
                    d.filter_search = filters.search || "";
                }',
            ])
            ->parameters($this->parameters(__('No attendance records found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('labour_text')->title(__('Labourer'))->orderable(false)->searchable(false),
            Column::computed('site_text')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('date_text')->title(__('Date'))->orderable(false)->searchable(false),
            Column::computed('present_text')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('day_text')->title(__('Day Value'))->orderable(false)->searchable(false),
        ];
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
