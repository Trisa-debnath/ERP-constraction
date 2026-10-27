<?php

namespace App\Http\Controllers\Backend\Equipment;

use App\DataTables\EquipmentStatusHistoryDataTable;
use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\StoreEquipmentStatusHistoryRequest;
use App\Models\Equipment;
use App\Modules\Equipment\Services\EquipmentService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class EquipmentStatusHistoryController extends Controller
{
    public function __construct(private readonly EquipmentService $equipmentService) {}

    public function index(Request $request, EquipmentStatusHistoryDataTable $dataTable)
    {
        return $dataTable->render('admin.equipment.status-history.index', [
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'equipmentOptions' => $this->equipmentOptions($request),
            'equipmentStatuses' => EquipmentStatus::options(),
        ]);
    }

    public function create(Request $request)
    {
        $equipment = $request->filled('equipment_id')
            ? EquipmentRepository::accessibleFindOrFail($request->user(), (int) $request->integer('equipment_id'))
            : null;

        return view('admin.equipment.status-history.create', [
            'equipment' => $equipment,
            'equipmentOptions' => $this->equipmentOptions($request),
            'equipmentMeta' => $this->equipmentMeta($request),
            'equipmentStatuses' => EquipmentStatus::manualOptions(),
            'conditionStatuses' => EquipmentCondition::options(),
        ]);
    }

    public function store(StoreEquipmentStatusHistoryRequest $request)
    {
        $equipment = $this->statusUpdatableEquipment($request, (int) $request->validated('equipment_id'));

        $data = $request->validated();
        $data['site_id'] = $equipment->assigned_site_id;

        $equipment = $this->equipmentService->updateOperationalStatus($equipment, $data, (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($equipment)->event('status-changed')->log('Updated equipment status');

        return to_route('admin.equipment.assets.show', $equipment)->withSuccess(__('Equipment status updated successfully.'));
    }

    private function statusUpdatableEquipment(Request $request, int $equipmentId): Equipment
    {
        if ($request->user()?->isSuperAdministrator()) {
            return Equipment::query()->findOrFail($equipmentId);
        }

        return EquipmentRepository::accessibleFindOrFail($request->user(), $equipmentId);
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
                    'working_status' => $item->working_status?->value ?? $item->working_status,
                    'condition_status' => $item->condition_status?->value ?? $item->condition_status,
                    'mileage' => $item->current_mileage,
                    'hour_meter' => $item->current_hour_meter,
                    'location' => $item->current_location,
                ],
            ])
            ->all();
    }
}
