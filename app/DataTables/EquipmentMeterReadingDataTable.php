<?php

namespace App\DataTables;

use App\Models\EquipmentMeterReading;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentMeterReadingDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('reading_time', fn (EquipmentMeterReading $reading): string => e($reading->reading_at?->format('d M Y, h:i A') ?? '—'))
            ->addColumn('equipment_summary', fn (EquipmentMeterReading $reading): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($reading->equipment?->equipment_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($reading->equipment?->equipment_code ?? '—').'</div>'
            ))
            ->addColumn('site_name', fn (EquipmentMeterReading $reading): string => e($reading->site?->site_name ?? __('No site context')))
            ->addColumn('meters', fn (EquipmentMeterReading $reading): HtmlString => new HtmlString(
                '<div>'.e(__('Mileage')).': '.e($reading->mileage_reading !== null ? number_format((float) $reading->mileage_reading, 2) : '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e(__('Hour Meter')).': '.e($reading->hour_meter_reading !== null ? number_format((float) $reading->hour_meter_reading, 2) : '—').'</div>'
            ))
            ->addColumn('recorded_by', fn (EquipmentMeterReading $reading): string => e($reading->recordedBy?->name ?? __('System')))
            ->rawColumns(['equipment_summary', 'meters']);
    }

    public function query(EquipmentMeterReading $model)
    {
        $equipmentIds = EquipmentRepository::accessibleQuery(auth()->user())->pluck('equipment.id');

        return $model->newQuery()
            ->with(['equipment.category', 'site.project', 'recordedBy'])
            ->whereIn('equipment_id', $equipmentIds)
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->whereHas('equipment', function ($equipmentQuery) use ($search) {
                    $equipmentQuery->where('equipment_name', 'like', "%{$search}%")
                        ->orWhere('equipment_code', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_equipment') !== '', fn ($query) => $query->where('equipment_id', (int) $this->stringInput('filter_equipment')))
            ->when($this->stringInput('filter_site') !== '', fn ($query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->latest('reading_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentMeterReadingsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.meter-readings.index'),
                'data' => 'function(d) {
                    const filters = window.equipmentMeterReadingFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_equipment = filters.equipment || "";
                    d.filter_site = filters.site || "";
                }',
            ])
            ->parameters($this->parameters(__('No meter readings recorded yet.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('reading_time')->title(__('Reading Time'))->orderable(false)->searchable(false),
            Column::computed('equipment_summary')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('meters')->title(__('Meters'))->orderable(false)->searchable(false),
            Column::computed('recorded_by')->title(__('Recorded By'))->orderable(false)->searchable(false),
        ];
    }

    // private function actions(EquipmentMeterReading $reading): string
    // {
    //     $actions = '<div class="inline-flex items-center gap-3">';

    //     if (auth()->user()?->can('admin.equipment.assets.show') && $reading->equipment) {
    //         $actions .= '<a href="'.e(route('admin.equipment.assets.show', $reading->equipment)).'" class="text-[#0F766E] font-medium">'.e(__('View Equipment')).'</a>';
    //     }

    //     return $actions.'</div>';
    // }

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
