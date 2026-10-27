<?php

namespace App\DataTables;

use App\Models\MaterialIssueRequest;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaterialIssueRequestDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('issue_summary', fn (MaterialIssueRequest $issueRequest): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($issueRequest->issue_request_number).'</div>'.
                '<div class="text-[#8D9BAD]">'.e(Str::limit($issueRequest->purpose_of_use, 48)).'</div>'
            ))
            ->addColumn('site_store', fn (MaterialIssueRequest $issueRequest): string => new HtmlString(
                '<div>'.e($issueRequest->site?->site_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($issueRequest->store?->store_name ?? '—').'</div>'
            ))
            ->addColumn('requester_name', fn (MaterialIssueRequest $issueRequest): string => e($issueRequest->requester?->name ?: '—'))
            ->addColumn('receiver_name', fn (MaterialIssueRequest $issueRequest): string => e($issueRequest->receiver_name ?: $issueRequest->requestedForEmployee?->name ?: '—'))
            ->addColumn('issue_date_text', fn (MaterialIssueRequest $issueRequest): string => e($issueRequest->issue_date?->format('d M Y') ?: '—'))
            ->addColumn('status_badge', fn (MaterialIssueRequest $issueRequest): string => $this->statusBadge($issueRequest->status?->value ?? $issueRequest->status))
            ->addColumn('confirmation_receipt', fn (MaterialIssueRequest $issueRequest): string => e($issueRequest->confirmation_receipt_number ?: '—'))
            ->addColumn('actions', fn (MaterialIssueRequest $issueRequest): string => auth()->user()?->can('admin.material-issuances.show')
                ? '<a href="'.e(route('admin.material-issuances.show', $issueRequest)).'" class="text-[#F59E0B] font-medium">'.e(__('Open')).'</a>'
                : '—')
            ->rawColumns(['issue_summary', 'site_store', 'status_badge', 'actions']);
    }

    public function query(MaterialIssueRequest $model)
    {
        $siteIds = array_keys($this->accessibleSites());

        return $model->newQuery()
            ->whereIn('site_id', $siteIds ?: [0])
            ->with(['site.project', 'store', 'requester', 'requestedForEmployee', 'siteManagerApprover', 'officeAdminConfirmer', 'issuer', 'items.material'])
            ->when($this->stringInput('filter_status') !== '', fn (Builder $query) => $query->where('status', $this->stringInput('filter_status')))
            ->when($this->stringInput('filter_site') !== '', fn (Builder $query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_search') !== '', function (Builder $query) {
                $search = $this->stringInput('filter_search');

                $query->where(function (Builder $builder) use ($search) {
                    $builder->where('issue_request_number', 'like', "%{$search}%")
                        ->orWhere('confirmation_receipt_number', 'like', "%{$search}%")
                        ->orWhere('receiver_name', 'like', "%{$search}%")
                        ->orWhere('purpose_of_use', 'like', "%{$search}%");
                });
            })
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('MaterialIssueRequestsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.material-issuances.index'),
                'data' => 'function(d) {
                    const filters = window.materialIssueFilters || {};
                    d.filter_site = filters.site || "";
                    d.filter_status = filters.status || "";
                    d.filter_search = filters.search || "";
                }',
            ])
            ->parameters($this->parameters(__('No material issue requests matched your filters.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('issue_summary')->title(__('Issue Number'))->orderable(false)->searchable(false),
            Column::computed('site_store')->title(__('Site / Store'))->orderable(false)->searchable(false),
            Column::computed('requester_name')->title(__('Requester'))->orderable(false)->searchable(false),
            Column::computed('receiver_name')->title(__('Receiver'))->orderable(false)->searchable(false),
            Column::computed('issue_date_text')->title(__('Issue Date'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('confirmation_receipt')->title(__('Confirmation Receipt'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function accessibleSites(): array
    {
        return SiteRepository::accessibleQuery(auth()->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'draft' => ['bg-[#F1F5F9]', 'text-[#64748B]'],
            'confirmed', 'issued', 'closed' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'site_manager_rejected' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            default => ['bg-[#DBEAFE]', 'text-[#1D4ED8]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e(ucwords(str_replace('_', ' ', $status ?? '—'))).'</span>';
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
