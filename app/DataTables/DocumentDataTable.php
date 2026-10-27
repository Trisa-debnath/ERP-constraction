<?php

namespace App\DataTables;

use App\Models\Document;
use App\Modules\Documents\Filters\DocumentFilter;
use App\Repositories\DocumentRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DocumentDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('document', fn (Document $document): string => view('admin.document.partials.table.document', compact('document'))->render())
            ->addColumn('site_folder', fn (Document $document): string => view('admin.document.partials.table.site-folder', compact('document'))->render())
            ->addColumn('category_name', fn (Document $document): string => e($document->category?->name ?? '—'))
            ->addColumn('current_version', fn (Document $document): string => view('admin.document.partials.table.current-version', compact('document'))->render())
            ->addColumn('creator_name', fn (Document $document): string => e($document->creator?->name ?? '—'))
            ->addColumn('state_badges', fn (Document $document): string => view('admin.document.partials.table.state', compact('document'))->render())
            ->addColumn('actions', fn (Document $document): string => view('admin.document.partials.table.actions', compact('document'))->render())
            ->rawColumns(['document', 'site_folder', 'current_version', 'state_badges', 'actions']);
    }

    public function query(Document $model)
    {
        $filters = [
            'search' => $this->stringInput('filter_search') ?: $this->stringInput('search'),
            'site' => $this->stringInput('site'),
            'folder' => $this->stringInput('folder'),
            'category' => $this->stringInput('category'),
            'creator' => $this->stringInput('creator'),
            'date_from' => $this->stringInput('date_from'),
            'date_to' => $this->stringInput('date_to'),
            'archived' => $this->stringInput('archived') ?: 'no',
        ];

        $query = DocumentRepository::accessibleQuery(auth()->user())
            ->select('documents.*')
            ->latest();

        return (new DocumentFilter($filters))->apply($query);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DocumentTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.documents.index'),
                'data' => 'function(d) {
                    const filters = window.documentFilters || {};
                    d.filter_search = filters.search || "";
                    d.site = filters.site || "";
                    d.folder = filters.folder || "";
                    d.category = filters.category || "";
                    d.creator = filters.creator || "";
                    d.date_from = filters.date_from || "";
                    d.date_to = filters.date_to || "";
                    d.archived = filters.archived ?? "no";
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
                    'emptyTable' => 'No documents match the current filters.',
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
            Column::computed('document')->title(__('Document'))->orderable(false)->searchable(false),
            Column::computed('site_folder')->title(__('Site / Folder'))->orderable(false)->searchable(false),
            Column::computed('category_name')->title(__('Category'))->orderable(false)->searchable(false),
            Column::computed('current_version')->title(__('Current Version'))->orderable(false)->searchable(false),
            Column::computed('creator_name')->title(__('Created By'))->orderable(false)->searchable(false),
            Column::computed('state_badges')->title(__('State'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
