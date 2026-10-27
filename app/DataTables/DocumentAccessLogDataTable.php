<?php

namespace App\DataTables;

use App\Models\Document;
use App\Models\FileDownloadLog;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DocumentAccessLogDataTable extends DataTable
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
            ->addColumn('user_name', fn (FileDownloadLog $log): string => e($log->user?->name ?? __('Unknown User')))
            ->addColumn('version_label', fn (FileDownloadLog $log): string => __('v:version', ['version' => $log->documentVersion?->version_no ?? '—']))
            ->addColumn('downloaded_at_label', fn (FileDownloadLog $log): string => e($log->downloaded_at?->format('d M Y, h:i A') ?? '—'))
            ->addColumn('ip_address_label', fn (FileDownloadLog $log): string => e($log->ip_address ?: __('No IP')))
            ->addColumn('user_agent_label', fn (FileDownloadLog $log): string => e($log->user_agent ?: __('No user agent captured')));
    }

    public function query(FileDownloadLog $model)
    {
        $document = $this->resolveDocument();

        return $model->newQuery()
            ->with(['user', 'documentVersion'])
            ->whereHas('documentVersion', fn ($query) => $query->where('document_id', $document->id))
            ->orderByDesc('downloaded_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DocumentAccessLogsTable')
            ->columns($this->getColumns())
            ->minifiedAjax(route('admin.documents.access-logs.table', $this->resolveDocument()))
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search access logs...',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'No entries to show',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'emptyTable' => 'No document downloads logged yet.',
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
            Column::computed('user_name')->title(__('User'))->orderable(false)->searchable(false),
            Column::computed('version_label')->title(__('Version'))->orderable(false)->searchable(false),
            Column::computed('downloaded_at_label')->title(__('Downloaded At'))->orderable(false)->searchable(false),
            Column::computed('ip_address_label')->title(__('IP Address'))->orderable(false)->searchable(false),
            Column::computed('user_agent_label')->title(__('User Agent'))->orderable(false)->searchable(false),
        ];
    }

    private function resolveDocument(): Document
    {
        return $this->document ?? request()->route('document');
    }
}
