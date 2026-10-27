<?php

namespace App\DataTables\MaterialReports;

use App\Enums\MaterialReportType;
use App\Modules\Reporting\Services\MaterialReportService;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

abstract class AbstractMaterialReportDataTable extends DataTable
{
    abstract protected function type(): MaterialReportType;

    public function __construct(private readonly MaterialReportService $materialReportService)
    {
    }

    public function dataTable($query)
    {
        return datatables()
            ->collection(collect($query))
            ->addIndexColumn();
    }

    public function query(): \Illuminate\Support\Collection
    {
        return $this->materialReportService->tableRows($this->type(), $this->filters(), auth()->user());
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId(str($this->type()->value)->studly().'ReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route($this->type()->routeName()),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    p.forEach(function(value, key) { d[key] = value; });
                }',
            ])
            ->parameters($this->parameters(__('No rows found for the current filters.')));
    }

    protected function getColumns(): array
    {
        $columns = [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
        ];

        foreach ($this->materialReportService->build($this->type(), $this->filters(), auth()->user())['columns'] as $column) {
            $columns[] = Column::make($column['key'])->title(__($column['label']));
        }

        return $columns;
    }

    protected function parameters(string $emptyTable): array
    {
        return [
            'dom' => "B<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
            'buttons' => ['colvis'],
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
            'searchDelay' => 350,
            'order' => [],
        ];
    }

    protected function filters(): array
    {
        return collect([
            'project_id',
            'site_id',
            'store_id',
            'material_category_id',
            'material_id',
            'supplier_id',
            'source_project_id',
            'source_site_id',
            'source_store_id',
            'destination_project_id',
            'destination_site_id',
            'destination_store_id',
            'status',
            'adjustment_type',
            'movement_type',
            'date_from',
            'date_to',
            'stock_date',
            'valuation_date',
        ])->mapWithKeys(function (string $key) {
            $value = request()->input($key);

            if (! is_scalar($value)) {
                return [$key => null];
            }

            $value = trim((string) $value);

            return [$key => $value === '' ? null : $value];
        })->all();
    }
}
