<?php

namespace App\DataTables;

use App\Models\ApprovalRequest;
use App\Modules\Approvals\Services\ApprovalEligibilityService;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ApprovalRequestDataTable extends DataTable
{
    public function __construct(private readonly ApprovalEligibilityService $approvalEligibilityService) {}

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('request_summary', fn (ApprovalRequest $item): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($item->title).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($item->request_number).'</div>'
            ))
            ->addColumn('workflow_name', fn (ApprovalRequest $item): string => e($item->workflow?->name ?? '—'))
            ->addColumn('site_name', fn (ApprovalRequest $item): string => e($item->site?->site_name ?: '—'))
            ->addColumn('current_step_name', fn (ApprovalRequest $item): string => e($item->currentStep?->step_name ?: '—'))
            ->addColumn('creator_name', fn (ApprovalRequest $item): string => e($item->creator?->name ?? '—'))
            ->addColumn('status_badge', fn (ApprovalRequest $item): string => $this->statusBadge($item->status?->value ?? $item->status))
            ->addColumn('actions', fn (ApprovalRequest $item): string => auth()->user()?->can('admin.approvals.requests.show')
                ? '<a href="'.e(route('admin.approvals.requests.show', $item)).'" class="text-[#F59E0B] font-medium">'.e(__('View')).'</a>'
                : '—')
            ->rawColumns(['request_summary', 'status_badge', 'actions']);
    }

    public function query(ApprovalRequest $model)
    {
        return $this->approvalEligibilityService->visibleQuery(auth()->user())
            ->with(['workflow', 'site.project', 'creator', 'submitter', 'currentStep'])
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('request_number', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('ApprovalRequestsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.approvals.requests.index'),
                'data' => 'function(d) {
                    const filters = window.approvalRequestFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No approval requests found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('request_summary')->title(__('Request'))->orderable(false)->searchable(false),
            Column::computed('workflow_name')->title(__('Workflow'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('current_step_name')->title(__('Current Step'))->orderable(false)->searchable(false),
            Column::computed('creator_name')->title(__('Created By'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'approved' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'rejected', 'cancelled' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            'returned' => ['bg-[#FFF7ED]', 'text-[#C2410C]'],
            'draft' => ['bg-[#F1F5F9]', 'text-[#64748B]'],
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
