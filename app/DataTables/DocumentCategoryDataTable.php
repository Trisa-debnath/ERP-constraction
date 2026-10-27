<?php

namespace App\DataTables;

use App\Models\DocumentCategory;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DocumentCategoryDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('category', fn (DocumentCategory $category): string => view('admin.document.categories.partials.table.category', compact('category'))->render())
            ->addColumn('description_text', fn (DocumentCategory $category): string => e($category->description ?: '—'))
            ->addColumn('documents_total', fn (DocumentCategory $category): string => (string) $category->documents_count)
            ->addColumn('status_badge', fn (DocumentCategory $category): string => view('admin.document.categories.partials.table.status', compact('category'))->render())
            ->addColumn('actions', fn (DocumentCategory $category): string => view('admin.document.categories.partials.table.actions', compact('category'))->render())
            ->rawColumns(['category', 'status_badge', 'actions']);
    }

    public function query(DocumentCategory $model)
    {
        return $model->newQuery()
            ->withCount('documents')
            ->when(request()->filled('filter_search') || request()->filled('search'), function ($query) {
                $search = $this->stringInput('filter_search') ?: $this->stringInput('search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                request()->filled('filter_status') || request()->filled('status'),
                fn ($query) => $query->where('status', $this->stringInput('filter_status') ?: $this->stringInput('status'))
            )
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DocumentCategoryTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.documents.categories.index'),
                'data' => 'function(d) {
                    const filters = window.documentCategoryFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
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
                    'emptyTable' => 'No document categories found.',
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth' => false,
                'order' => [],
            ]);
    }

    protected function getColumns(): array
    {
        $columns = [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('category')->title(__('Category'))->orderable(false)->searchable(false),
            Column::computed('description_text')->title(__('Description'))->orderable(false)->searchable(false),
            Column::computed('documents_total')->title(__('Documents'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
        ];

        if (auth()->user()?->canManageDocumentCategories()) {
            $columns[] = Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false)->addClass('text-right');
        }

        return $columns;
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
