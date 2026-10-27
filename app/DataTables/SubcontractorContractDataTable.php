<?php

namespace App\DataTables;

use App\Models\SubcontractorContract;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SubcontractorContractDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('contract', fn (SubcontractorContract $contract): string => $this->contractColumn($contract))
            ->addColumn('subcontractor_text', fn (SubcontractorContract $contract): string => e($contract->subcontractor?->name ?: '—'))
            ->addColumn('site_text', fn (SubcontractorContract $contract): string => e($contract->site?->site_name ?: '—'))
            ->addColumn('value_text', fn (SubcontractorContract $contract): string => number_format((float) $contract->contract_value, 2))
            ->addColumn('end_text', fn (SubcontractorContract $contract): string => e(optional($contract->end_date)->format('d M Y') ?: '—'))
            ->addColumn('status_badge', fn (SubcontractorContract $contract): string => $this->statusBadge($contract->status?->value ?? $contract->status))
            ->addColumn('actions', fn (SubcontractorContract $contract): string => $this->actions($contract))
            ->rawColumns(['contract', 'status_badge', 'actions']);
    }

    public function query(SubcontractorContract $model)
    {
        return $model->newQuery()
            ->with(['subcontractor', 'site'])
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('contract_number', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhereHas('subcontractor', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('SubcontractorContractsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.subcontractors.contracts.index'),
                'data' => 'function(d) {
                    const filters = window.subcontractorContractFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No contracts found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('contract')->title(__('Contract'))->orderable(false)->searchable(false),
            Column::computed('subcontractor_text')->title(__('Subcontractor'))->orderable(false)->searchable(false),
            Column::computed('site_text')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('value_text')->title(__('Contract Value'))->orderable(false)->searchable(false),
            Column::computed('end_text')->title(__('End Date'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function contractColumn(SubcontractorContract $contract): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($contract->contract_number).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($contract->title).'</div>'
        );
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'active' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'completed' => ['bg-[#EFF6FF]', 'text-[#2563EB]'],
            'closed' => ['bg-[#F1F5F9]', 'text-[#64748B]'],
            'cancelled' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            default => ['bg-[#FFFBEB]', 'text-[#D97706]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e($this->label($status)).'</span>';
    }

    private function actions(SubcontractorContract $contract): string
    {
        $links = [];

        if (auth()->user()?->can('admin.subcontractors.contracts.show')) {
            $links[] = '<a href="'.e(route('admin.subcontractors.contracts.show', $contract)).'" class="text-[#0EA5E9] font-medium">'.e(__('View')).'</a>';
        }

        if (auth()->user()?->can('admin.subcontractors.contracts.update')) {
            $links[] = '<a href="'.e(route('admin.subcontractors.contracts.edit', $contract)).'" class="text-[#F59E0B] font-medium">'.e(__('Edit')).'</a>';
        }

        return $links === [] ? '—' : implode(' <span class="text-[#E2E6EA]">|</span> ', $links);
    }

    private function label(?string $value): string
    {
        return $value ? ucwords(str_replace('_', ' ', $value)) : '—';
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
}
