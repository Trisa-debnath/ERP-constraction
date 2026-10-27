<?php

namespace App\Http\Controllers\Backend\Equipment;

use App\DataTables\EquipmentMaintenancePlanDataTable;
use App\Enums\EquipmentMaintenanceTriggerType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\EquipmentMaintenancePlanRequest;
use App\Models\Equipment;
use App\Models\EquipmentMaintenancePlan;
use App\Modules\Equipment\Services\EquipmentMaintenancePlanService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class EquipmentMaintenancePlanController extends Controller
{
    public function __construct(private readonly EquipmentMaintenancePlanService $planService) {}

    public function index(Request $request, EquipmentMaintenancePlanDataTable $dataTable)
    {
        return $dataTable->render('admin.equipment.maintenance-plans.index', [
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'equipmentOptions' => $this->equipmentOptions($request),
            'triggerTypes' => EquipmentMaintenanceTriggerType::options(),
            'statusOptions' => [
                'active' => __('Active'),
                'inactive' => __('Inactive'),
            ],
        ]);
    }

    public function create(Request $request)
    {
        $equipment = $request->filled('equipment_id')
            ? EquipmentRepository::accessibleFindOrFail($request->user(), (int) $request->integer('equipment_id'))
            : null;

        return view('admin.equipment.maintenance-plans.create', $this->formData($request, new EquipmentMaintenancePlan([
            'equipment_id' => $equipment?->id,
            'site_id' => $equipment?->assigned_site_id,
            'trigger_type' => EquipmentMaintenanceTriggerType::Date,
            'lead_days' => 7,
            'lead_mileage' => 100,
            'lead_hours' => 10,
            'last_service_date' => now()->toDateString(),
            'last_service_mileage' => $equipment?->current_mileage,
            'last_service_hour_meter' => $equipment?->current_hour_meter,
            'is_active' => true,
        ]), $equipment));
    }

    public function store(EquipmentMaintenancePlanRequest $request)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), (int) $request->validated('equipment_id', $request->input('equipment_id')));

        if ($request->filled('site_id')) {
            SiteRepository::accessibleFindOrFail($request->user(), (int) $request->integer('site_id'));
        }

        $plan = $this->planService->create($equipment, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($plan)->event('created')->log('Created maintenance plan');

        return to_route('admin.equipment.maintenance-plans.index')->withSuccess(__('Maintenance plan created successfully.'));
    }

    public function update(EquipmentMaintenancePlanRequest $request, EquipmentMaintenancePlan $plan)
    {
        $plan = $this->accessiblePlan($request, $plan);

        if ($request->filled('site_id')) {
            SiteRepository::accessibleFindOrFail($request->user(), (int) $request->integer('site_id'));
        }

        $plan = $this->planService->update($plan, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($plan)->event('updated')->log('Updated maintenance plan');

        return $request->user()->can('admin.equipment.maintenance-plans.index')
            ? to_route('admin.equipment.maintenance-plans.index')->withSuccess(__('Maintenance plan updated successfully.'))
            : to_route('admin.equipment.assets.show', $plan->equipment)->withSuccess(__('Maintenance plan updated successfully.'));
    }

    private function formData(Request $request, EquipmentMaintenancePlan $maintenancePlan, ?Equipment $equipment = null): array
    {
        return [
            'maintenancePlan' => $maintenancePlan,
            'equipment' => $equipment,
            'equipmentOptions' => $this->equipmentOptions($request),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'triggerTypes' => EquipmentMaintenanceTriggerType::options(),
            'statusOptions' => [
                '1' => __('Active'),
                '0' => __('Inactive'),
            ],
        ];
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

    private function accessiblePlan(Request $request, EquipmentMaintenancePlan $plan): EquipmentMaintenancePlan
    {
        $equipmentIds = EquipmentRepository::accessibleQuery($request->user())->pluck('equipment.id');

        return EquipmentMaintenancePlan::query()
            ->whereIn('equipment_id', $equipmentIds)
            ->findOrFail($plan->id);
    }
}
