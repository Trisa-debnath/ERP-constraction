<?php

namespace App\DataTables;

use App\Enums\ConstructionRole;
use App\Models\Attachment;
use App\Repositories\SiteRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AttachmentDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addColumn('card', fn (Attachment $a): string => view('admin.media-library.partials.card', ['attachment' => $a])->render())
            ->rawColumns(['card']);
    }

    public function query(Attachment $model)
    {
        $user = auth()->user();
        $accessibleSiteIds = SiteRepository::accessibleQuery($user)->pluck('id');

        $query = Attachment::query()
            ->with(['site', 'uploader', 'mediaFolder', 'mediaCategory'])
            ->whereIn('site_id', $accessibleSiteIds)
            ->whereNull('deleted_at');

        if (! $user->isSuperAdministrator()) {
            $query->where('uploaded_by', $user->id);
        }

        $site     = $this->stringInput('site');
        $category = $this->stringInput('category');
        $folder   = $this->stringInput('folder');
        $search   = $this->stringInput('filter_search');

        if ($site) {
            $query->where('site_id', (int) $site);
        }
        if ($category) {
            $query->where('media_category_id', (int) $category);
        }
        if ($folder) {
            $query->where('media_folder_id', (int) $folder);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('original_name', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%");
            });
        }

        return $query->latest('uploaded_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('AttachmentTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url'  => route('admin.media-library.index'),
                'data' => 'function(d) {
                    var f = window.mediaFilters || {};
                    d.filter_search = f.search || "";
                    d.site          = f.site   || "";
                    d.category      = f.category || "";
                    d.folder        = f.folder   || "";
                }',
            ])
            ->parameters([
                'dom'        => "t<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'pageLength' => 24,
                'searching'  => false,
                'lengthChange' => false,
                'language'   => [
                    'info'         => 'Showing _START_ to _END_ of _TOTAL_ files',
                    'infoEmpty'    => 'No files to show',
                    'infoFiltered' => '',
                    'emptyTable'   => 'No files match the current filters.',
                    'paginate'     => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'autoWidth' => false,
                'order'     => [],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('card')->title('')->orderable(false)->searchable(false),
        ];
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
