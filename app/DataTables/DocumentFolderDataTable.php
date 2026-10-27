<?php

namespace App\DataTables;

use App\Models\DocumentFolder;
use App\Repositories\DocumentFolderRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DocumentFolderDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('folder', fn (DocumentFolder $folder): string => view('admin.document.folders.partials.table.folder', compact('folder'))->render())
            ->addColumn('site_name', fn (DocumentFolder $folder): string => e($folder->site?->site_name ?? '—'))
            ->addColumn('parent_name', fn (DocumentFolder $folder): string => e($folder->parent?->name ?? __('Top Level')))
            ->addColumn('path_display', fn (DocumentFolder $folder): string => e($folder->path ?: __('Top Level')))
            ->addColumn('creator_name', fn (DocumentFolder $folder): string => e($folder->creator?->name ?? '—'))
            ->addColumn('actions', fn (DocumentFolder $folder): string => view('admin.document.folders.partials.table.actions', compact('folder'))->render())
            ->rawColumns(['folder', 'actions']);
    }

    public function query(DocumentFolder $model)
    {
        return DocumentFolderRepository::accessibleQuery(auth()->user())
            ->select('document_folders.*')
            ->when(request()->filled('filter_search') || request()->filled('search'), function ($query) {
                $search = $this->stringInput('filter_search') ?: $this->stringInput('search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('path', 'like', "%{$search}%");
                });
            })
            ->when(
                request()->filled('filter_site_id') || request()->filled('site_id'),
                fn ($query) => $query->where('site_id', (int) ($this->stringInput('filter_site_id') ?: $this->stringInput('site_id')))
            )
            ->orderBy('site_id')
            ->orderBy('path');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DocumentFolderTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.documents.folders.index'),
                'data' => 'function(d) {
                    const filters = window.documentFolderFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_site_id = filters.site_id || "";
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
                    'emptyTable' => 'No document folders found.',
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
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('folder')->title(__('Folder'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('parent_name')->title(__('Parent'))->orderable(false)->searchable(false),
            Column::computed('path_display')->title(__('Path'))->orderable(false)->searchable(false),
            Column::computed('creator_name')->title(__('Created By'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
