<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Attachment\StoreAttachmentRequest;
use App\Models\Attachment;
use App\Models\Employee;
use App\Models\Equipment;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialTransfer;
use App\Models\ProgressReport;
use App\Models\Project;
use App\Models\PurchaseReceipt;
use App\Models\Site;
use App\Modules\Common\Attachments\AttachmentService;
use App\Repositories\EmployeeRepository;
use App\Repositories\EquipmentRepository;
use App\Repositories\ProgressReportRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function __construct(private readonly AttachmentService $attachmentService) {}

    public function download(Request $request, Attachment $attachment)
    {
        abort_unless($this->attachmentService->canDownload($request->user(), $attachment), 403);

        $this->attachmentService->logDownload($attachment, $request->user(), $request);

        return $this->attachmentService->downloadResponse(
            $attachment,
            $request->boolean('inline')
        );
    }

    public function storeForProject(StoreAttachmentRequest $request, Project $project)
    {
        $project = ProjectRepository::accessibleQuery($request->user())->findOrFail($project->id);

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($project, $file, (int) $request->user()->id, [
                'site_id'         => (int) $request->validated('site_id'),
                'media_folder_id' => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id' => (int) $request->validated('category_id'),
                'purpose'         => $request->validated('purpose'),
                'metadata'        => ['notes' => $request->validated('notes')],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($project)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded project attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function storeForSite(StoreAttachmentRequest $request, Site $site)
    {
        $site = SiteRepository::accessibleFindOrFail($request->user(), $site->id);

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($site, $file, (int) $request->user()->id, [
                'site_id'         => (int) $request->validated('site_id'),
                'media_folder_id' => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id' => (int) $request->validated('category_id'),
                'purpose'         => $request->validated('purpose'),
                'metadata'        => ['notes' => $request->validated('notes')],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($site)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded site attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function storeForEmployee(StoreAttachmentRequest $request, Employee $employee)
    {
        $employee = EmployeeRepository::accessibleFindOrFail($request->user(), $employee->id);

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($employee, $file, (int) $request->user()->id, [
                'site_id'         => (int) $request->validated('site_id'),
                'media_folder_id' => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id' => (int) $request->validated('category_id'),
                'purpose'         => $request->validated('purpose'),
                'metadata'        => ['notes' => $request->validated('notes')],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($employee)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded employee attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function storeForEquipment(StoreAttachmentRequest $request, Equipment $equipment)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($equipment, $file, (int) $request->user()->id, [
                'site_id'         => (int) $request->validated('site_id'),
                'media_folder_id' => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id' => (int) $request->validated('category_id'),
                'purpose'         => $request->validated('purpose'),
                'metadata'        => ['notes' => $request->validated('notes')],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($equipment)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded equipment attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function storeForEquipmentMovement(StoreAttachmentRequest $request, Equipment $equipment, EquipmentMovement $equipmentMovement)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        abort_unless((int) $equipmentMovement->equipment_id === (int) $equipment->id, 404);

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($equipmentMovement, $file, (int) $request->user()->id, [
                'site_id'            => (int) $request->validated('site_id'),
                'media_folder_id'    => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id'  => (int) $request->validated('category_id'),
                'purpose'            => $request->validated('purpose'),
                'metadata'           => ['notes' => $request->validated('notes')],
                'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($equipmentMovement)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded equipment movement attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function storeForEquipmentMaintenance(StoreAttachmentRequest $request, EquipmentMaintenanceRecord $maintenanceRecord)
    {
        EquipmentRepository::accessibleFindOrFail($request->user(), $maintenanceRecord->equipment_id);

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($maintenanceRecord, $file, (int) $request->user()->id, [
                'site_id'            => (int) $request->validated('site_id'),
                'media_folder_id'    => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id'  => (int) $request->validated('category_id'),
                'purpose'            => $request->validated('purpose'),
                'metadata'           => ['notes' => $request->validated('notes')],
                'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($maintenanceRecord)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded equipment maintenance attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function storeForProgressReport(StoreAttachmentRequest $request, ProgressReport $progressReport)
    {
        $progressReport = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($progressReport, $file, (int) $request->user()->id, [
                'site_id' => (int) $request->validated('site_id'),
                'media_folder_id' => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id' => (int) $request->validated('category_id'),
                'purpose' => $request->validated('purpose'),
                'metadata' => ['notes' => $request->validated('notes')],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($progressReport)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded progress report attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function storeForPurchaseReceipt(StoreAttachmentRequest $request, PurchaseReceipt $purchaseReceipt)
    {
        SiteRepository::accessibleFindOrFail($request->user(), (int) $purchaseReceipt->site_id);

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($purchaseReceipt, $file, (int) $request->user()->id, [
                'site_id'         => (int) $request->validated('site_id'),
                'media_folder_id' => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id' => (int) $request->validated('category_id'),
                'purpose'         => $request->validated('purpose'),
                'metadata'        => ['notes' => $request->validated('notes')],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($purchaseReceipt)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded purchase receipt attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function storeForMaterialTransfer(StoreAttachmentRequest $request, MaterialTransfer $materialTransfer)
    {
        $materialTransfer = MaterialTransfer::query()->findOrFail($materialTransfer->id);
        abort_unless(
            SiteRepository::accessibleQuery($request->user())
                ->where(fn ($query) => $query
                    ->whereKey($materialTransfer->source_site_id)
                    ->orWhereKey($materialTransfer->destination_site_id))
                ->exists(),
            404
        );

        $files = collect($request->file('files', []))
            ->filter()
            ->values();

        if ($request->file('file')) {
            $files->prepend($request->file('file'));
        }

        $attachments = collect();

        foreach ($files as $file) {
            $attachments->push($this->attachmentService->storeFor($materialTransfer, $file, (int) $request->user()->id, [
                'site_id'         => (int) $request->validated('site_id'),
                'media_folder_id' => $request->validated('folder_id') ? (int) $request->validated('folder_id') : null,
                'media_category_id' => (int) $request->validated('category_id'),
                'purpose'         => $request->validated('purpose'),
                'metadata'        => ['notes' => $request->validated('notes')],
            ]));
        }

        activity()
            ->causedBy($request->user())
            ->performedOn($materialTransfer)
            ->event('attachment-uploaded')
            ->withProperties([
                'attachment_ids' => $attachments->pluck('id')->all(),
                'attachment_count' => $attachments->count(),
            ])
            ->log('Uploaded material transfer attachment');

        return back()->withSuccess($attachments->count() > 1
            ? __('Attachments uploaded successfully.')
            : __('Attachment uploaded successfully.'));
    }

    public function destroyForProject(Request $request, Project $project, Attachment $attachment)
    {
        $project = ProjectRepository::accessibleQuery($request->user())->findOrFail($project->id);
        $attachment = $project->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($project)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted project attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }

    public function destroyForSite(Request $request, Site $site, Attachment $attachment)
    {
        $site = SiteRepository::accessibleFindOrFail($request->user(), $site->id);
        $attachment = $site->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($site)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted site attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }

    public function destroyForEmployee(Request $request, Employee $employee, Attachment $attachment)
    {
        $employee = EmployeeRepository::accessibleFindOrFail($request->user(), $employee->id);
        $attachment = $employee->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($employee)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted employee attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }

    public function destroyForEquipment(Request $request, Equipment $equipment, Attachment $attachment)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        $attachment = $equipment->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($equipment)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted equipment attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }

    public function destroyForEquipmentMovement(Request $request, Equipment $equipment, EquipmentMovement $equipmentMovement, Attachment $attachment)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        abort_unless((int) $equipmentMovement->equipment_id === (int) $equipment->id, 404);
        $attachment = $equipmentMovement->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($equipmentMovement)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted equipment movement attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }

    public function destroyForEquipmentMaintenance(Request $request, EquipmentMaintenanceRecord $maintenanceRecord, Attachment $attachment)
    {
        EquipmentRepository::accessibleFindOrFail($request->user(), $maintenanceRecord->equipment_id);
        $attachment = $maintenanceRecord->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($maintenanceRecord)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted equipment maintenance attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }

    public function destroyForProgressReport(Request $request, ProgressReport $progressReport, Attachment $attachment)
    {
        $progressReport = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        abort_unless($progressReport->canBeEditedBy($request->user()), 403);
        $attachment = $progressReport->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($progressReport)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted progress report attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }

    public function destroyForPurchaseReceipt(Request $request, PurchaseReceipt $purchaseReceipt, Attachment $attachment)
    {
        SiteRepository::accessibleFindOrFail($request->user(), (int) $purchaseReceipt->site_id);
        $attachment = $purchaseReceipt->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($purchaseReceipt)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted purchase receipt attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }

    public function destroyForMaterialTransfer(Request $request, MaterialTransfer $materialTransfer, Attachment $attachment)
    {
        $materialTransfer = MaterialTransfer::query()->findOrFail($materialTransfer->id);
        abort_unless(
            SiteRepository::accessibleQuery($request->user())
                ->where(fn ($query) => $query
                    ->whereKey($materialTransfer->source_site_id)
                    ->orWhereKey($materialTransfer->destination_site_id))
                ->exists(),
            404
        );

        $attachment = $materialTransfer->attachments()->whereKey($attachment->id)->firstOrFail();

        $this->attachmentService->delete($attachment);

        activity()
            ->causedBy($request->user())
            ->performedOn($materialTransfer)
            ->event('attachment-deleted')
            ->withProperties(['attachment_id' => $attachment->id])
            ->log('Deleted material transfer attachment');

        return back()->withSuccess(__('Attachment deleted successfully.'));
    }
}
