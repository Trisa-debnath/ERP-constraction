<?php

namespace App\DataTables;

use App\Enums\ProgressReportPeriodType;
use App\Models\ProgressReport;
use App\Repositories\ProgressReportRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ProgressReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('report_number_display', fn (ProgressReport $report): string => view('admin.progress-report.partials.table.report-number', compact('report'))->render())
            ->addColumn('site_display', fn (ProgressReport $report): string => view('admin.progress-report.partials.table.site', compact('report'))->render())
            ->addColumn('period_type_label', function (ProgressReport $report): string {
                $periodType = $report->period_type?->value;

                return e(ProgressReportPeriodType::options()[$periodType] ?? ucfirst(str_replace('_', ' ', (string) $periodType)));
            })
            ->addColumn('report_date_display', fn (ProgressReport $report): string => e($report->report_date?->format('d M Y') ?? '—'))
            ->addColumn('progress_percentage_display', fn (ProgressReport $report): string => number_format((float) ($report->progress_percentage ?? 0), 2).'%')
            ->addColumn('status_badge', fn (ProgressReport $report): string => view('admin.progress-report.partials.table.status', compact('report'))->render())
            ->addColumn('prepared_by_name', fn (ProgressReport $report): string => e($report->preparedBy?->name ?? '—'))
            ->addColumn('submitted_by_name', fn (ProgressReport $report): string => e($report->submittedBy?->name ?? '—'))
            ->addColumn('approved_by_name', fn (ProgressReport $report): string => e($report->approvedBy?->name ?? '—'))
            ->addColumn('created_at_display', fn (ProgressReport $report): string => e($report->created_at?->format('d M Y h:i A') ?? '—'))
            ->addColumn('actions', fn (ProgressReport $report): string => view('admin.progress-report.partials.table.actions', compact('report'))->render())
            ->rawColumns(['report_number_display', 'site_display', 'status_badge', 'actions']);
    }

    public function query(ProgressReport $model): Builder
    {
        $filters = $this->filters();

        return ProgressReportRepository::accessibleQuery(auth()->user())
            ->select('progress_reports.*')
            ->withCount(['workItems', 'issueItems', 'attachments'])
            ->when($filters['site'] !== '', fn (Builder $builder) => $builder->where('site_id', $filters['site']))
            ->when($filters['period_type'] !== '', fn (Builder $builder) => $builder->where('period_type', $filters['period_type']))
            ->when($filters['status'] !== '', fn (Builder $builder) => $builder->where('status', $filters['status']))
            ->when($filters['month'] !== '', function (Builder $builder) use ($filters) {
                $date = Carbon::parse($filters['month'].'-01');

                $builder->whereBetween('report_date', [
                    $date->copy()->startOfMonth()->toDateString(),
                    $date->copy()->endOfMonth()->toDateString(),
                ]);
            })
            ->when($filters['search'] !== '', function (Builder $builder) use ($filters) {
                $search = $filters['search'];

                $builder->where(function (Builder $query) use ($search) {
                    $query->where('report_number', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%")
                        ->orWhereHas('site', fn (Builder $siteQuery) => $siteQuery->where('site_name', 'like', "%{$search}%"));
                });
            })
            ->latest('report_date')
            ->latest('id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('ProgressReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.progress-reports.index'),
                'data' => 'function(d) {
                    const filters = window.progressReportFilters || {};
                    d.search = filters.search || "";
                    d.site = filters.site || "";
                    d.period_type = filters.period_type || "";
                    d.status = filters.status || "";
                    d.month = filters.month || "";
                }',
            ])
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search...',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'No entries to show',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'emptyTable' => 'No progress reports found for the current filters.',
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth' => false,
                'order' => [],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->width(40)->orderable(false)->searchable(false),
            Column::computed('report_number_display')->title(__('Report Number'))->orderable(false)->searchable(false),
            Column::computed('site_display')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('period_type_label')->title(__('Period Type'))->name('period_type')->searchable(false),
            Column::computed('report_date_display')->title(__('Report Date'))->name('report_date')->searchable(false),
            Column::computed('progress_percentage_display')->title(__('Progress Percentage'))->name('progress_percentage')->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('prepared_by_name')->title(__('Prepared By'))->orderable(false)->searchable(false),
            Column::computed('submitted_by_name')->title(__('Submitted By'))->orderable(false)->searchable(false),
            Column::computed('approved_by_name')->title(__('Approved By'))->orderable(false)->searchable(false),
            Column::computed('created_at_display')->title(__('Created At'))->name('created_at')->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false)->addClass('text-center'),
        ];
    }

    private function filters(): array
    {
        return [
            'search' => $this->stringInput('search'),
            'site' => $this->stringInput('site'),
            'period_type' => $this->stringInput('period_type'),
            'status' => $this->stringInput('status'),
            'month' => $this->stringInput('month'),
        ];
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? trim((string) $value) : '';
    }
}
