<?php

namespace App\DataTables;

use App\Models\Subcontractor;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SubcontractorDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('subcontractor', fn (Subcontractor $subcontractor): string => $this->subcontractorColumn($subcontractor))
            ->addColumn('type_text', fn (Subcontractor $subcontractor): string => e($this->label($subcontractor->type?->value ?? $subcontractor->type)))
            ->addColumn('contact_text', fn (Subcontractor $subcontractor): string => e($subcontractor->contact_person ?: '—').($subcontractor->phone ? ' / '.e($subcontractor->phone) : ''))
            ->addColumn('kra_text', fn (Subcontractor $subcontractor): string => e($subcontractor->kra_pin ?: '—'))
            ->addColumn('status_badge', fn (Subcontractor $subcontractor): string => $this->statusBadge($subcontractor->status?->value ?? $subcontractor->status))
            ->addColumn('actions', fn (Subcontractor $subcontractor): string => $this->actions($subcontractor))
            ->rawColumns(['subcontractor', 'status_badge', 'actions']);
    }

    public function query(Subcontractor $model)
    {
        return $model->newQuery()
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('subcontractor_code', 'like', "%{$search}%")
                        ->orWhere('kra_pin', 'like', "%{$search}%")
                        ->orWhere('contact_person', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_type') !== '', fn ($query) => $query->where('type', $this->stringInput('filter_type')))
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('SubcontractorsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.subcontractors.subcontractors.index'),
                'data' => 'function(d) {
                    const filters = window.subcontractorFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_type = filters.type || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No subcontractors found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('subcontractor')->title(__('Subcontractor'))->orderable(false)->searchable(false),
            Column::computed('type_text')->title(__('Type'))->orderable(false)->searchable(false),
            Column::computed('contact_text')->title(__('Contact'))->orderable(false)->searchable(false),
            Column::computed('kra_text')->title(__('KRA PIN'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function subcontractorColumn(Subcontractor $subcontractor): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($subcontractor->name).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($subcontractor->subcontractor_code).'</div>'
        );
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'active' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'inactive' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            default => ['bg-[#F1F5F9]', 'text-[#64748B]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e($this->label($status)).'</span>';
    }

    private function actions(Subcontractor $subcontractor): string
    {
        $links = [];

        if (auth()->user()?->can('admin.subcontractors.subcontractors.show')) {
            $links[] = '<a href="'.e(route('admin.subcontractors.subcontractors.show', $subcontractor)).'" class="text-[#0EA5E9] font-medium">'.e(__('View')).'</a>';
        }

        if (auth()->user()?->can('admin.subcontractors.subcontractors.update')) {
            $links[] = '<a href="'.e(route('admin.subcontractors.subcontractors.edit', $subcontractor)).'" class="text-[#F59E0B] font-medium">'.e(__('Edit')).'</a>';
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
