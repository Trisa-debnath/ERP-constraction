<?php

namespace App\Http\Controllers\Backend\Equipment;

use App\DataTables\EquipmentMeterReadingDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\StoreEquipmentMeterReadingRequest;
use App\Models\Equipment;
use App\Modules\Equipment\Services\EquipmentService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class EquipmentMeterReadingController extends Controller
{
    public function __construct(private readonly EquipmentService $equipmentService) {}

    public function index(Request $request, EquipmentMeterReadingDataTable $dataTable)
    {
        return $dataTable->render('admin.equipment.meter-readings.index', [
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'equipmentOptions' => $this->equipmentOptions($request),
        ]);
    }

    public function create(Request $request)
    {
        $equipment = $request->filled('equipment_id')
            ? EquipmentRepository::accessibleFindOrFail($request->user(), (int) $request->integer('equipment_id'))
            : null;

        return view('admin.equipment.meter-readings.create', [
            'equipment' => $equipment,
            'equipmentOptions' => $this->equipmentOptions($request),
            'equipmentMeta' => $this->equipmentMeta($request),
        ]);
    }

    public function store(StoreEquipmentMeterReadingRequest $request)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), (int) $request->validated('equipment_id'));

        $data = $request->validated();
        $data['site_id'] = $equipment->assigned_site_id;

        $equipment = $this->equipmentService->recordMeterReading($equipment, $data, (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($equipment)->event('meter-recorded')->log('Recorded equipment meter reading');

        return to_route('admin.equipment.assets.show', $equipment)->withSuccess(__('Meter reading recorded successfully.'));
    }

    private function equipmentOptions(Request $request): array
    {
        return EquipmentRepository::accessibleQuery($request->user())
            ->orderBy('equipment_name')
            ->get()
            ->mapWithKeys(fn (Equipment $item): array => [
                $item->id => trim($item->equipment_code.' - '.$item->equipment_name),
            ])
            ->all();
    }

    private function equipmentMeta(Request $request): array
    {
        return EquipmentRepository::accessibleQuery($request->user())
            ->get()
            ->mapWithKeys(fn (Equipment $item): array => [
                $item->id => [
                    'site_id' => $item->assigned_site_id,
                    'site_name' => $item->assignedSite?->site_name ?? __('Unassigned'),
                    'store_name' => $item->assignedStore?->store_name ?? __('Unassigned'),
                    'mileage' => $item->current_mileage,
                    'hour_meter' => $item->current_hour_meter,
                    'location' => $item->current_location,
                ],
            ])
            ->all();
    }
}
