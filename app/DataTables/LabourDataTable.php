<?php

namespace App\DataTables;

use App\Models\Labourer;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LabourDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('labourer', fn (Labourer $labourer): string => $this->labourerColumn($labourer))
            ->addColumn('skill_text', fn (Labourer $labourer): string => e($this->label($labourer->skill_type?->value ?? $labourer->skill_type)))
            ->addColumn('profession_text', fn (Labourer $labourer): string => e($labourer->profession ?: '—'))
            ->addColumn('kra_text', fn (Labourer $labourer): string => e($labourer->kra_pin ?: '—'))
            ->addColumn('rate_text', fn (Labourer $labourer): string => number_format((float) $labourer->daily_rate, 2))
            ->addColumn('site_text', fn (Labourer $labourer): string => e($labourer->site?->site_name ?: '—'))
            ->addColumn('status_badge', fn (Labourer $labourer): string => $this->statusBadge($labourer->status?->value ?? $labourer->status))
            ->addColumn('actions', fn (Labourer $labourer): string => $this->actions($labourer))
            ->rawColumns(['labourer', 'status_badge', 'actions']);
    }

    public function query(Labourer $model)
    {
        return $model->newQuery()
            ->with('site')
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('labour_code', 'like', "%{$search}%")
                        ->orWhere('id_no', 'like', "%{$search}%")
                        ->orWhere('kra_pin', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_skill') !== '', fn ($query) => $query->where('skill_type', $this->stringInput('filter_skill')))
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('LabourersTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.labour.labourers.index'),
                'data' => 'function(d) {
                    const filters = window.labourFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_skill = filters.skill || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No labourers found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('labourer')->title(__('Labourer'))->orderable(false)->searchable(false),
            Column::computed('skill_text')->title(__('Skill'))->orderable(false)->searchable(false),
            Column::computed('profession_text')->title(__('Profession'))->orderable(false)->searchable(false),
            Column::computed('kra_text')->title(__('KRA PIN'))->orderable(false)->searchable(false),
            Column::computed('rate_text')->title(__('Daily Rate'))->orderable(false)->searchable(false),
            Column::computed('site_text')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function labourerColumn(Labourer $labourer): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($labourer->name).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($labourer->labour_code).'</div>'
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

    private function actions(Labourer $labourer): string
    {
        $links = [];

        if (auth()->user()?->can('admin.labour.labourers.show')) {
            $links[] = '<a href="'.e(route('admin.labour.labourers.show', $labourer)).'" class="text-[#0EA5E9] font-medium">'.e(__('View')).'</a>';
        }

        if (auth()->user()?->can('admin.labour.labourers.update')) {
            $links[] = '<a href="'.e(route('admin.labour.labourers.edit', $labourer)).'" class="text-[#F59E0B] font-medium">'.e(__('Edit')).'</a>';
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
