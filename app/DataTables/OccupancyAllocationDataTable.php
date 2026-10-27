<?php

namespace App\DataTables;

use App\Enums\OccupancyStatus;
use App\Models\OccupancyAllocation;
use App\Repositories\OccupancyAllocationRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class OccupancyAllocationDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('occupant', function (OccupancyAllocation $allocation): string {
                $occupant = $allocation->occupant;

                if ($occupant === null) {
                    return '—';
                }

                return '<div class="min-w-[180px]"><p class="font-semibold text-[#0F172A]">'.e($occupant->occupant_name).'</p><p class="text-xs text-[#8D9BAD] mt-1">'.e($occupant->occupant_code).'</p></div>';
            })
            ->addColumn('occupant_type', fn (OccupancyAllocation $allocation): string => $allocation->occupant?->type?->name ? str($allocation->occupant->type->name)->replace('_', ' ')->title()->toString() : '—')
            ->addColumn('site_name', fn (OccupancyAllocation $allocation): string => e($allocation->site?->site_name ?? '—'))
            ->addColumn('project_name', fn (OccupancyAllocation $allocation): string => e($allocation->site?->project?->project_name ?? '—'))
            ->addColumn('allocated_from_date', fn (OccupancyAllocation $allocation): string => e($allocation->allocated_from?->format('d M Y') ?? '—'))
            ->addColumn('expected_release', fn (OccupancyAllocation $allocation): string => e($allocation->expected_release_date?->format('d M Y') ?? '—'))
            ->addColumn('released_on', fn (OccupancyAllocation $allocation): string => e($allocation->allocated_to?->format('d M Y') ?? '—'))
            ->addColumn('status_badge', function (OccupancyAllocation $allocation): string {
                $status = $allocation->status?->value ?? '';
                $classes = match ($status) {
                    OccupancyStatus::Active->value => 'bg-[#ECFDF3] text-[#027A48]',
                    OccupancyStatus::Ended->value => 'bg-[#EFF6FF] text-[#1D4ED8]',
                    OccupancyStatus::Cancelled->value => 'bg-[#FEF2F2] text-[#DC2626]',
                    default => 'bg-[#F8FAFC] text-[#475467]',
                };

                return '<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium '.$classes.'">'.e(str($status)->headline()->toString() ?: '—').'</span>';
            })
            ->addColumn('actions', function (OccupancyAllocation $allocation): string {
                $occupant = $allocation->occupant;

                if ($occupant === null || ! auth()->user()?->can('admin.occupancy.occupants.show')) {
                    return '—';
                }

                return '<a href="'.e(route('admin.occupancy.occupants.show', $occupant)).'" class="text-[#0F172A] hover:text-[#FF6A00]">'.e(__('View Occupant')).'</a>';
            })
            ->rawColumns(['occupant', 'status_badge', 'actions']);
    }

    public function query(OccupancyAllocation $model)
    {
        $search = $this->stringInput('search');
        $status = $this->stringInput('status');
        $site = $this->stringInput('site');
        $type = $this->stringInput('type');
        $dateFrom = $this->stringInput('date_from');
        $dateTo = $this->stringInput('date_to');

        return OccupancyAllocationRepository::accessibleQuery(auth()->user())
            ->select('occupancy_allocations.*')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('allocation_area', 'like', "%{$search}%")
                        ->orWhere('end_reason', 'like', "%{$search}%")
                        ->orWhere('remarks', 'like', "%{$search}%")
                        ->orWhereHas('occupant', function ($occupantQuery) use ($search) {
                            $occupantQuery->where('occupant_name', 'like', "%{$search}%")
                                ->orWhere('occupant_code', 'like', "%{$search}%")
                                ->orWhere('identity_number', 'like', "%{$search}%")
                                ->orWhere('contact_number', 'like', "%{$search}%")
                                ->orWhere('company_name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('site', function ($siteQuery) use ($search) {
                            $siteQuery->where('site_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($site !== '', fn ($query) => $query->where('site_id', $site))
            ->when($type !== '', fn ($query) => $query->whereHas('occupant', fn ($occupantQuery) => $occupantQuery->where('type', $type)))
            ->when($dateFrom !== '', fn ($query) => $query->whereDate('allocated_from', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($query) => $query->whereDate('allocated_from', '<=', $dateTo))
            ->latest('allocated_from');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('OccupancyAllocationTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.occupancy.allocations.index'),
                'data' => 'function(d) {
                    d.search = window.occupancyAllocationSearch || "";
                    d.status = window.occupancyAllocationStatus || "";
                    d.site = window.occupancyAllocationSite || "";
                    d.type = window.occupancyAllocationType || "";
                    d.date_from = window.occupancyAllocationDateFrom || "";
                    d.date_to = window.occupancyAllocationDateTo || "";
                }',
            ])
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'responsive' => true,
                'autoWidth' => false,
                'order' => [],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false),
            Column::computed('occupant')->title(__('Occupant'))->orderable(false)->searchable(false),
            Column::computed('occupant_type')->title(__('Type'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('project_name')->title(__('Project'))->orderable(false)->searchable(false),
            Column::make('allocation_area')->title(__('Area / Room'))->orderable(false)->searchable(false),
            Column::computed('allocated_from_date')->title(__('Allocated From'))->orderable(false)->searchable(false),
            Column::computed('expected_release')->title(__('Expected Release'))->orderable(false)->searchable(false),
            Column::computed('released_on')->title(__('Released On'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
