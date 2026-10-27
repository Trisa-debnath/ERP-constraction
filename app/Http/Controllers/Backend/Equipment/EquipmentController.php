<?php

namespace App\Http\Controllers\Backend\Equipment;

use App\DataTables\EquipmentAssetDataTable;
use App\DataTables\EquipmentAssignmentDataTable;
use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMeterType;
use App\Enums\EquipmentOwnershipType;
use App\Enums\EquipmentStatus;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\EquipmentRequest;
use App\Http\Requests\Backend\Equipment\StoreEquipmentAssignmentRequest;
use App\Models\ApprovalWorkflow;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Equipment\Services\EquipmentService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function __construct(private readonly EquipmentService $equipmentService) {}

    public function index(Request $request, EquipmentAssetDataTable $dataTable)
    {
        return $dataTable->render('admin.equipment.assets.index', [
            'categories' => EquipmentCategory::query()->orderBy('name')->pluck('name', 'id')->all(),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'equipmentStatuses' => EquipmentStatus::options(),
            'ownershipTypes' => EquipmentOwnershipType::options(),
            'recordStatuses' => RecordStatus::options(),
        ]);
    }

    public function assignmentsIndex(Request $request, EquipmentAssignmentDataTable $dataTable)
    {
        return $dataTable->render('admin.equipment.assignments.index', [
            'equipmentOptions' => $this->assignableEquipmentOptions($request),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'conditionStatuses' => EquipmentCondition::options(),
        ]);
    }

    public function createAssignment(Request $request)
    {
        $equipment = null;

        if ($request->filled('equipment_id')) {
            $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), (int) $request->integer('equipment_id'));
            $equipment->loadMissing(['assignedSite.project', 'assignedStore.site.project']);
        }

        return view('admin.equipment.assignments.create', $this->assignmentFormData($request, $equipment));
    }

    public function create(Request $request)
    {
        return view('admin.equipment.assets.create', array_merge(
            $this->formData($request, new Equipment([
                'ownership_type' => EquipmentOwnershipType::Owned,
                'working_status' => EquipmentStatus::Available,
                'condition_status' => EquipmentCondition::Good,
                'meter_type' => EquipmentMeterType::None,
                'status' => RecordStatus::Active,
            ])),
            ['equipmentStatuses' => EquipmentStatus::manualOptions()]
        ));
    }

    public function store(EquipmentRequest $request)
    {
        $this->ensureAccessibleSiteAndStore(
            $request,
            (int) $request->integer('assigned_site_id'),
            (int) $request->integer('assigned_store_id')
        );

        $equipment = $this->equipmentService->createEquipment($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($equipment)->event('created')->log('Created equipment');

        return to_route('admin.equipment.assets.index')->withSuccess(__('Equipment created successfully.'));
    }

    public function show(Request $request, Equipment $equipment)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);

        return view('admin.equipment.assets.show', array_merge(
            $this->formData($request, $equipment),
            ['equipment' => $equipment]
        ));
    }

    public function edit(Request $request, Equipment $equipment)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);

        return view('admin.equipment.assets.edit', $this->formData($request, $equipment));
    }

    public function update(EquipmentRequest $request, Equipment $equipment)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);

        $this->ensureAccessibleSiteAndStore(
            $request,
            (int) $request->integer('assigned_site_id'),
            (int) $request->integer('assigned_store_id')
        );

        $equipment = $this->equipmentService->updateEquipment($equipment, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($equipment)->event('updated')->log('Updated equipment');

        return to_route('admin.equipment.assets.index')->withSuccess(__('Equipment updated successfully.'));
    }

    public function storeAssignment(StoreEquipmentAssignmentRequest $request, ?Equipment $equipment = null)
    {
        $equipmentId = $equipment?->id ?? (int) $request->integer('equipment_id');
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipmentId);

        $this->ensureAccessibleSiteAndStore(
            $request,
            (int) $request->integer('site_id'),
            (int) $request->integer('store_id')
        );

        $equipment = $this->equipmentService->createAssignment($equipment, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($equipment)->event('assignment-created')->log('Created equipment assignment');

        return to_route('admin.equipment.assets.show', $equipment)->withSuccess(__('Equipment assignment recorded successfully.'));
    }

    public function archiveToggle(Request $request, Equipment $equipment)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        $equipment = $this->equipmentService->toggleArchive($equipment, (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($equipment)
            ->event('archive-toggled')
            ->withProperties(['record_status' => $equipment->status?->value])
            ->log($equipment->archived_at ? 'Archived equipment' : 'Restored equipment');

        return back()->withSuccess(__('Equipment archive status updated.'));
    }

    private function formData(Request $request, Equipment $equipment): array
    {
        $equipment->loadMissing([
            'category',
            'assignedSite.project',
            'assignedStore.site.project',
            'assignments.site.project',
            'assignments.store.site.project',
            'assignments.assignedBy',
            'assignments.receivedBy',
            'meterReadings.site.project',
            'meterReadings.recordedBy',
            'statusHistories.site.project',
            'statusHistories.assignment',
            'statusHistories.changedBy',
            'movements.sourceSite.project',
            'movements.destinationSite.project',
            'movements.creator',
            'movements.dispatcher',
            'movements.receiver',
            'movements.approver',
            'movements.approvalRequests.currentStep',
            'movements.attachments.uploader',
            'maintenancePlans.site.project',
            'maintenancePlans.records',
            'maintenancePlans.reminders',
            'maintenanceRecords.site.project',
            'maintenanceRecords.supplier',
            'maintenanceRecords.approver',
            'maintenanceRecords.costItems',
            'maintenanceRecords.histories.actor',
            'maintenanceRecords.approvalRequests.currentStep',
            'maintenanceRecords.attachments.uploader',
            'attachments.uploader',
        ]);

        return [
            'equipment' => $equipment,
            'categories' => EquipmentCategory::query()->orderBy('name')->pluck('name', 'id')->all(),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->get(),
            'stores' => $this->accessibleStores($request),
            'users' => User::query()->orderBy('name')->pluck('name', 'id')->all(),
            'ownershipTypes' => EquipmentOwnershipType::options(),
            'equipmentStatuses' => EquipmentStatus::options(),
            'conditionStatuses' => EquipmentCondition::options(),
            'meterTypes' => EquipmentMeterType::options(),
            'recordStatuses' => RecordStatus::options(),
            'movementWorkflows' => ApprovalWorkflow::query()
                ->where('is_active', true)
                ->where('applies_to_type', EquipmentMovement::class)
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
            'maintenanceWorkflows' => ApprovalWorkflow::query()
                ->where('is_active', true)
                ->where('applies_to_type', EquipmentMaintenanceRecord::class)
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
        ];
    }

    private function assignmentFormData(Request $request, ?Equipment $equipment = null): array
    {
        $equipmentCollection = EquipmentRepository::accessibleQuery($request->user())
            ->with(['assignedSite.project', 'assignedStore.site.project'])
            ->orderBy('equipment_name')
            ->get();

        return [
            'equipment' => $equipment,
            'users' => User::query()->orderBy('name')->pluck('name', 'id')->all(),
            'equipmentOptions' => $equipmentCollection
                ->mapWithKeys(fn (Equipment $item): array => [
                    $item->id => trim($item->equipment_code.' - '.$item->equipment_name),
                ])
                ->all(),
            'equipmentMeta' => $equipmentCollection
                ->mapWithKeys(fn (Equipment $item): array => [
                    $item->id => [
                        'site_id' => $item->assigned_site_id,
                        'site_name' => $item->assignedSite?->site_name,
                        'store_id' => $item->assigned_store_id,
                        'store_name' => $item->assignedStore?->store_name,
                    ],
                ])
                ->all(),
            'conditionStatuses' => EquipmentCondition::options(),
            'equipmentStatuses' => EquipmentStatus::manualOptions(),
        ];
    }

    private function assignableEquipmentOptions(Request $request): array
    {
        return EquipmentRepository::accessibleQuery($request->user())
            ->orderBy('equipment_name')
            ->get()
            ->mapWithKeys(fn (Equipment $item): array => [
                $item->id => trim($item->equipment_code.' - '.$item->equipment_name),
            ])
            ->all();
    }

    private function accessibleStores(Request $request): array
    {
        $siteIds = SiteRepository::accessibleQuery($request->user())->pluck('sites.id')->all();

        return SiteStore::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->orderBy('store_name')
            ->get()
            ->mapWithKeys(fn (SiteStore $store): array => [
                $store->id => trim($store->store_name.' ('.$store->store_code.')'),
            ])
            ->all();
    }

    private function ensureAccessibleSiteAndStore(Request $request, int $siteId, int $storeId): void
    {
        SiteRepository::accessibleFindOrFail($request->user(), $siteId);

        SiteStore::query()
            ->whereKey($storeId)
            ->where('site_id', $siteId)
            ->firstOrFail();
    }
}
