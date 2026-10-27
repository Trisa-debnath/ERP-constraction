<?php

namespace App\Http\Controllers\Backend\Equipment;

use App\DataTables\EquipmentMaintenanceRecordDataTable;
use App\Enums\EquipmentMaintenanceStatus;
use App\Enums\EquipmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\CompleteEquipmentMaintenanceRequest;
use App\Http\Requests\Backend\Equipment\EquipmentMaintenanceRecordRequest;
use App\Http\Requests\Backend\Equipment\StartEquipmentMaintenanceRequest;
use App\Models\Equipment;
use App\Models\EquipmentMaintenancePlan;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\MediaCategory;
use App\Models\MediaFolder;
use App\Models\Supplier;
use App\Modules\Common\Attachments\AttachmentService;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Modules\Equipment\Services\EquipmentMaintenanceRecordService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class EquipmentMaintenanceRecordController extends Controller
{
    public function __construct(
        private readonly EquipmentMaintenanceRecordService $recordService,
        private readonly PrintableDocumentService $printableDocumentService,
        private readonly AttachmentService $attachmentService,
    ) {}

    public function index(Request $request, EquipmentMaintenanceRecordDataTable $dataTable)
    {
        return $dataTable->render('admin.equipment.maintenance.index', [
            'statuses' => EquipmentMaintenanceStatus::options(),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
        ]);
    }

    public function create(Request $request)
    {
        $equipment = EquipmentRepository::accessibleQuery($request->user())
            ->when($request->filled('equipment_id'), fn ($query) => $query->whereKey($request->integer('equipment_id')))
            ->first();

        return view('admin.equipment.maintenance.create', $this->formData($request, new EquipmentMaintenanceRecord([
            'service_date' => now()->toDateString(),
            'status' => EquipmentMaintenanceStatus::Scheduled,
            'site_id' => $equipment?->assigned_site_id,
            'current_mileage' => $equipment?->current_mileage,
            'current_hour_meter' => $equipment?->current_hour_meter,
        ]), $equipment));
    }

    public function store(EquipmentMaintenanceRecordRequest $request)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), (int) $request->validated('equipment_id', $request->input('equipment_id')));
        $record = $this->recordService->createDraft($equipment, $request->validated(), $request->user());
        $this->storeCreateAttachment($request, $record);

        activity()->causedBy($request->user())->performedOn($record)->event('created')->log('Created maintenance record');

        return to_route('admin.equipment.maintenance.show', $record)->withSuccess(__('Maintenance record created successfully.'));
    }

    public function show(Request $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        $record = $this->accessibleRecord($request, $maintenanceRecord);

        return view('admin.equipment.maintenance.show', [
            'maintenanceRecord' => $record,
            'equipmentStatuses' => EquipmentStatus::options(),
            'attachmentFolders' => $this->attachmentFolderOptions(),
            'attachmentCategories' => MediaCategory::query()
                ->whereNull('deleted_at')
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
            'defaultAttachmentFolderId' => MediaFolder::query()
                ->where('slug', 'equipment-maintenance')
                ->value('id'),
            'canSubmit' => $request->user()->can('admin.equipment.maintenance.submit')
                && (int) $record->created_by === (int) $request->user()->id
                && in_array($record->status, [EquipmentMaintenanceStatus::Scheduled, EquipmentMaintenanceStatus::Pending], true)
                && is_null($record->approved_at),
            'canStart' => $request->user()->can('admin.equipment.maintenance.start')
                && $record->status === EquipmentMaintenanceStatus::Pending
                && filled($record->approved_at),
            'canComplete' => $request->user()->can('admin.equipment.maintenance.complete')
                && $record->status === EquipmentMaintenanceStatus::InProgress,
            'canCancel' => $request->user()->can('admin.equipment.maintenance.cancel')
                && (int) $record->created_by === (int) $request->user()->id
                && ! in_array($record->status, [EquipmentMaintenanceStatus::Completed, EquipmentMaintenanceStatus::InProgress, EquipmentMaintenanceStatus::Cancelled], true),
        ]);
    }

    public function edit(Request $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        $record = $this->accessibleRecord($request, $maintenanceRecord);

        return view('admin.equipment.maintenance.edit', $this->formData($request, $record, $record->equipment));
    }

    public function update(EquipmentMaintenanceRecordRequest $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        $record = $this->accessibleRecord($request, $maintenanceRecord);
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), (int) $request->validated('equipment_id'));
        $record = $this->recordService->updateDraft($record, $equipment, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($record)->event('updated')->log('Updated maintenance record');

        return to_route('admin.equipment.maintenance.show', $record)->withSuccess(__('Maintenance record updated successfully.'));
    }

    public function submit(Request $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        $record = $this->accessibleRecord($request, $maintenanceRecord);
        abort_unless((int) $record->created_by === (int) $request->user()->id, 403);

        $record = $this->recordService->submitForApproval($record, $request->user());

        activity()->causedBy($request->user())->performedOn($record)->event('submitted')->log('Submitted maintenance record for approval');

        return to_route('admin.equipment.maintenance.show', $record)->withSuccess(__('Maintenance record submitted for approval.'));
    }

    public function start(StartEquipmentMaintenanceRequest $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        $record = $this->accessibleRecord($request, $maintenanceRecord);
        $record = $this->recordService->start($record, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($record)->event('started')->log('Started maintenance work');

        return to_route('admin.equipment.maintenance.show', $record)->withSuccess(__('Maintenance work started successfully.'));
    }

    public function complete(CompleteEquipmentMaintenanceRequest $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        $record = $this->accessibleRecord($request, $maintenanceRecord);
        $record = $this->recordService->complete($record, $request->validated(), $request->user());
        $this->storeCompletionAttachments($request, $record);

        activity()->causedBy($request->user())->performedOn($record)->event('completed')->log('Completed maintenance work');

        return to_route('admin.equipment.maintenance.show', $record)->withSuccess(__('Maintenance completed successfully.'));
    }

    public function cancel(Request $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        $record = $this->accessibleRecord($request, $maintenanceRecord);
        abort_unless((int) $record->created_by === (int) $request->user()->id, 403);

        $record = $this->recordService->cancel($record, $request->user(), $request->string('remarks')->toString() ?: null);

        activity()->causedBy($request->user())->performedOn($record)->event('cancelled')->log('Cancelled maintenance record');

        return to_route('admin.equipment.maintenance.show', $record)->withSuccess(__('Maintenance record cancelled successfully.'));
    }

    private function accessibleRecord(Request $request, EquipmentMaintenanceRecord $maintenanceRecord): EquipmentMaintenanceRecord
    {
        $equipmentIds = EquipmentRepository::accessibleQuery($request->user())->pluck('equipment.id');

        return EquipmentMaintenanceRecord::query()
            ->with([
                'plan',
                'equipment.category',
                'equipment.assignedSite.project',
                'site.project',
                'supplier',
                'approver',
                'creator',
                'updater',
                'costItems',
                'histories.actor',
                'reminders',
                'approvalRequests.currentStep',
                'approvalRequests.actions.actor',
                'attachments.uploader',
                'printableDocuments.logs.actor',
                'printableDocuments.archiveRecords',
                'digitalSignatures.signatureAttachment',
                'digitalSignatures.signer',
            ])
            ->whereIn('equipment_id', $equipmentIds)
            ->findOrFail($maintenanceRecord->id);
    }

    public function print(Request $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        $record = $this->accessibleRecord($request, $maintenanceRecord);

        return $this->printableDocumentService->stream(
            $record,
            'equipment_maintenance',
            $request->user(),
            $request
        );
    }

    private function formData(Request $request, EquipmentMaintenanceRecord $record, ?Equipment $equipment = null): array
    {
        $equipmentOptions = EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all();
        $selectedEquipment = $equipment ?: ($record->equipment_id ? EquipmentRepository::accessibleFindOrFail($request->user(), (int) $record->equipment_id) : null);
        $sites = SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all();

        return [
            'maintenanceRecord' => $record->loadMissing('costItems'),
            'equipment' => $selectedEquipment,
            'equipmentOptions' => $equipmentOptions,
            'equipmentMeta' => $this->equipmentMeta($request),
            'sites' => $sites,
            'suppliers' => Supplier::query()->orderBy('supplier_name')->pluck('supplier_name', 'id')->all(),
            'statuses' => EquipmentMaintenanceStatus::options(),
            'equipmentStatuses' => EquipmentStatus::options(),
            'plans' => $selectedEquipment
                ? EquipmentMaintenancePlan::query()->where('equipment_id', $selectedEquipment->id)->where('is_active', true)->orderBy('plan_name')->pluck('plan_name', 'id')->all()
                : [],
            'attachmentFolders' => $this->attachmentFolderOptions(),
            'attachmentCategories' => MediaCategory::query()
                ->whereNull('deleted_at')
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
            'defaultAttachmentFolderId' => MediaFolder::query()
                ->where('slug', 'equipment-maintenance')
                ->value('id'),
        ];
    }

    private function equipmentMeta(Request $request): array
    {
        $equipmentItems = EquipmentRepository::accessibleQuery($request->user())
            ->with(['assignedSite:id,site_name', 'assignedStore:id,store_name'])
            ->get();

        $plansByEquipment = EquipmentMaintenancePlan::query()
            ->whereIn('equipment_id', $equipmentItems->pluck('id'))
            ->where('is_active', true)
            ->orderBy('plan_name')
            ->get(['id', 'equipment_id', 'plan_name'])
            ->groupBy('equipment_id')
            ->map(fn ($plans) => $plans->map(fn (EquipmentMaintenancePlan $plan): array => [
                'id' => $plan->id,
                'text' => $plan->plan_name,
            ])->values()->all());

        return $equipmentItems
            ->mapWithKeys(fn (Equipment $item): array => [
                $item->id => [
                    'site_id' => $item->assigned_site_id,
                    'site_name' => $item->assignedSite?->site_name ?? __('Unassigned'),
                    'store_id' => $item->assigned_store_id,
                    'store_name' => $item->assignedStore?->store_name ?? __('Unassigned'),
                    'plans' => $plansByEquipment->get($item->id, []),
                ],
            ])
            ->all();
    }

    private function storeCreateAttachment(EquipmentMaintenanceRecordRequest $request, EquipmentMaintenanceRecord $record): void
    {
        $files = $request->file('attachment_files', []);

        if (empty($files)) {
            return;
        }

        foreach ($files as $file) {
            $this->attachmentService->storeFor($record, $file, (int) $request->user()->id, [
                'site_id' => $record->site_id ?: $record->equipment?->assigned_site_id,
                'media_folder_id' => $request->integer('attachment_folder_id') ?: null,
                'media_category_id' => (int) $request->integer('attachment_category_id'),
                'purpose' => __('Maintenance record attachment'),
                'metadata' => ['notes' => $request->validated('attachment_notes')],
                'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'],
            ]);
        }
    }

    private function storeCompletionAttachments(CompleteEquipmentMaintenanceRequest $request, EquipmentMaintenanceRecord $record): void
    {
        foreach ($request->file('completion_images', []) as $image) {
            $this->attachmentService->storeFor($record, $image, (int) $request->user()->id, [
                'site_id' => $record->site_id ?: $record->equipment?->assigned_site_id,
                'media_folder_id' => $request->integer('completion_image_folder_id') ?: null,
                'media_category_id' => $request->integer('completion_image_category_id') ?: null,
                'purpose' => __('Maintenance completion image'),
                'metadata' => ['notes' => $request->validated('completion_image_notes')],
                'allowed_extensions' => ['jpg', 'jpeg', 'png'],
            ]);
        }
    }

    private function attachmentFolderOptions(): array
    {
        $options = [];
        $parents = MediaFolder::query()
            ->with('children')
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        foreach ($parents as $parent) {
            $options[$parent->id] = $parent->name;

            foreach ($parent->children->sortBy('name') as $child) {
                $options[$child->id] = '— '.$child->name;
            }
        }

        return $options;
    }
}
