<?php

namespace App\DataTables;

use App\Models\Document;
use App\Models\DocumentVersion;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DocumentVersionDataTable extends DataTable
{
    private ?Document $document = null;

    public function forDocument(Document $document): self
    {
        $this->document = $document;

        return $this;
    }

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addColumn('version', fn (DocumentVersion $version): string => view('admin.document.partials.version-table.version', [
                'version' => $version,
                'document' => $this->document,
            ])->render())
            ->addColumn('file_meta', fn (DocumentVersion $version): string => view('admin.document.partials.version-table.file-meta', compact('version'))->render())
            ->addColumn('change_notes_text', fn (DocumentVersion $version): string => e($version->change_notes ?: __('No change notes provided.')))
            ->addColumn('actions', fn (DocumentVersion $version): string => view('admin.document.partials.version-table.actions', compact('version'))->render())
            ->rawColumns(['version', 'file_meta', 'actions']);
    }

    public function query(DocumentVersion $model)
    {
        $document = $this->resolveDocument();

        return $model->newQuery()
            ->with('uploader')
            ->where('document_id', $document->id)
            ->orderByDesc('version_no');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DocumentVersionsTable')
            ->columns($this->getColumns())
            ->minifiedAjax(route('admin.documents.versions.table', $this->resolveDocument()))
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search versions...',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'No entries to show',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'emptyTable' => 'No document versions available.',
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth' => false,
                'order' => [[0, 'desc']],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('version')->title(__('Version'))->orderable(false)->searchable(false),
            Column::computed('file_meta')->title(__('File'))->orderable(false)->searchable(false),
            Column::computed('change_notes_text')->title(__('Change Notes'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function resolveDocument(): Document
    {
        return $this->document ?? request()->route('document');
    }
}
