<?php

namespace App\DataTables;

use App\Models\SiteManagerAssignment;
use App\Repositories\SiteRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SiteManagerAssignmentDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('site_summary', fn (SiteManagerAssignment $assignment): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($assignment->site?->site_name ?? '—').'</div>'.
                '<div class="text-sm text-[#8D9BAD]">'.e($assignment->site?->site_code ?? '—').'</div>'
            ))
            ->addColumn('project_name', fn (SiteManagerAssignment $assignment): string => $assignment->site?->project?->project_name ?? __('No project'))
            ->addColumn('manager_name', fn (SiteManagerAssignment $assignment): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($assignment->manager?->name ?? '—').'</div>'.
                '<div class="text-sm text-[#8D9BAD]">'.e($assignment->site?->assignedSiteManager?->name ?? __('No current site manager')).'</div>'
            ))
            ->addColumn('assignment_window', fn (SiteManagerAssignment $assignment): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($assignment->assigned_from?->format('d M Y') ?? '—').'</div>'.
                '<div class="text-sm text-[#8D9BAD]">'.e($assignment->assigned_to?->format('d M Y') ?? __('Present')).'</div>'
            ))
            ->addColumn('status_badge', fn (SiteManagerAssignment $assignment): string => $this->statusBadge($assignment))
            ->addColumn('remarks_text', fn (SiteManagerAssignment $assignment): string => $assignment->remarks ?: '—')
            ->addColumn('actions', fn (SiteManagerAssignment $assignment): string => $this->actions($assignment))
            ->rawColumns(['site_summary', 'manager_name', 'assignment_window', 'status_badge', 'actions']);
    }

    public function query(SiteManagerAssignment $model)
    {
        return $model->newQuery()
            ->with([
                'site.project',
                'site.assignedSiteManager',
                'manager',
            ])
            ->whereIn('site_id', SiteRepository::accessibleQuery(auth()->user())->select('sites.id'))
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($assignmentQuery) use ($search) {
                    $assignmentQuery->whereHas('site', function ($siteQuery) use ($search) {
                        $siteQuery->where('site_name', 'like', "%{$search}%")
                            ->orWhere('site_code', 'like', "%{$search}%");
                    })->orWhereHas('manager', function ($managerQuery) use ($search) {
                        $managerQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->when($this->stringInput('filter_project') !== '', function ($query) {
                $query->whereHas('site', function ($siteQuery) {
                    $siteQuery->where('project_id', (int) $this->stringInput('filter_project'));
                });
            })
            ->when($this->stringInput('filter_manager') !== '', fn ($query) => $query->where('manager_user_id', (int) $this->stringInput('filter_manager')))
            ->when($this->stringInput('filter_status') === 'active', fn ($query) => $query->whereNull('assigned_to'))
            ->when($this->stringInput('filter_status') === 'ended', fn ($query) => $query->whereNotNull('assigned_to'))
            ->latest('assigned_from');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('SiteAssignmentsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.sites.assignments'),
                'data' => 'function(d) {
                    const filters = window.siteAssignmentFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_project = filters.project || "";
                    d.filter_manager = filters.manager || "";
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
                    'emptyTable' => __('No assignments found'),
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth' => false,
                'pagingType' => 'simple_numbers',
                'order' => [],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('site_summary')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('project_name')->title(__('Project'))->orderable(false)->searchable(false),
            Column::computed('manager_name')->title(__('Manager'))->orderable(false)->searchable(false),
            Column::computed('assignment_window')->title(__('Assignment Period'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('remarks_text')->title(__('Remarks'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function statusBadge(SiteManagerAssignment $assignment): string
    {
        if (! $assignment->assigned_to) {
            return '<span class="inline-flex items-center rounded-full bg-[#ECFDF3] px-3 py-1 text-xs font-semibold text-[#15803D]">'.
                e(__('Active')).
                '</span>';
        }

        return '<span class="inline-flex items-center rounded-full bg-[#FEF2F2] px-3 py-1 text-xs font-semibold text-[#DC2626]">'.
            e(__('Ended')).
            '</span>';
    }

    private function actions(SiteManagerAssignment $assignment): string
    {
        if ($assignment->assigned_to) {
            return '<span class="text-sm text-[#94A3B8]">'.e(__('No action')).'</span>';
        }

        if (! auth()->user()?->can('admin.sites.assignments.update')) {
            return '—';
        }

        $modalId = 'end-assignment-'.$assignment->id.'-modal';

        return '<div class="inline-flex justify-end">'.
            '<button type="button" onclick="toggleModal(\''.$modalId.'\')" class="inline-flex items-center rounded-full border border-[#FECACA] px-4 py-2 text-sm font-medium text-[#DC2626] transition hover:bg-[#FEF2F2]">'.
                e(__('End Assignment')).
            '</button>'.
            '</div>'.
            '<div id="'.$modalId.'" class="modal_container" style="display: none;">'.
                '<div class="modal_backdrop" onclick="toggleModal(\''.$modalId.'\')"></div>'.
                '<div class="modal_content" style="width: 480px; max-width: 100%;">'.
                    '<div class="mb-6 flex items-center justify-between">'.
                        '<h3 class="text-lg font-bold text-[#0F172A]">'.e(__('End Assignment')).'</h3>'.
                        '<button type="button" onclick="toggleModal(\''.$modalId.'\')" class="text-[#94A3B8] hover:text-[#0F172A]">'.
                            '<i class="fa-solid fa-xmark text-xl"></i>'.
                        '</button>'.
                    '</div>'.
                    '<form method="POST" action="'.e(route('admin.sites.assignments.update', $assignment)).'">'.
                        csrf_field().
                        method_field('PUT').
                        '<div class="space-y-4">'.
                            '<div>'.
                                '<label class="mb-2 block text-sm font-medium text-[#0F172A]">'.e(__('Manager')).'</label>'.
                                '<p class="text-base font-semibold text-[#0F172A]">'.e($assignment->manager?->name ?? '—').'</p>'.
                            '</div>'.
                            '<div>'.
                                '<label class="mb-2 block text-sm font-medium text-[#0F172A]">'.e(__('Site')).'</label>'.
                                '<p class="text-base text-[#64748B]">'.e($assignment->site?->site_name ?? '—').'</p>'.
                            '</div>'.
                            '<div>'.
                                '<label class="mb-2 block text-sm font-medium text-[#0F172A]">'.e(__('Assigned To Date')).'</label>'.
                                '<input type="date" name="assigned_to" value="'.e(now()->format('Y-m-d')).'" class="custom-input !m-0 w-full">'.
                            '</div>'.
                            '<div>'.
                                '<label class="mb-2 block text-sm font-medium text-[#0F172A]">'.e(__('Remarks')).'</label>'.
                                '<textarea name="remarks" rows="3" class="custom-input !m-0 w-full">'.e($assignment->remarks ?? '').'</textarea>'.
                            '</div>'.
                        '</div>'.
                        '<div class="mt-6 flex items-center justify-end gap-3">'.
                            '<button type="button" onclick="toggleModal(\''.$modalId.'\')" class="rounded-full border border-[#E2E8F0] px-5 py-2.5 text-sm font-medium text-[#64748B]">'.
                                e(__('Cancel')).
                            '</button>'.
                            '<button type="submit" class="rounded-full border border-[#FF6A00] bg-[#FFFBEB] px-5 py-2.5 text-sm font-medium text-[#B45309] transition hover:bg-[#FF6A00] hover:text-white">'.
                                e(__('End Assignment')).
                            '</button>'.
                        '</div>'.
                    '</form>'.
                '</div>'.
            '</div>';
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? trim((string) $value) : '';
    }
}
