<?php

namespace App\Modules\Common\Attachments;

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
use App\Models\User;
use App\Repositories\AttachmentRepository;
use App\Repositories\EmployeeRepository;
use App\Repositories\EquipmentRepository;
use App\Repositories\FileDownloadLogRepository;
use App\Repositories\ProgressReportRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\SiteRepository;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentService
{
    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_MIME_MAP = [
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png' => ['image/png', 'image/x-png'],
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword', 'application/vnd.ms-office'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xls' => ['application/vnd.ms-excel', 'application/msexcel', 'application/x-msexcel'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
    ];

    /**
     * @param  array{
     *     disk?: string,
     *     directory?: string,
     *     purpose?: string|null,
     *     media_category_id?: int|null,
     *     site_id?: int|null,
     *     media_folder_id?: int|null,
     *     metadata?: array<string, mixed>|null,
     *     max_size_kb?: int|null,
     *     allowed_extensions?: array<int, string>|null
     * }  $options
     */
    public function storeFor(Model $attachable, UploadedFile $file, int $actorId, array $options = []): Attachment
    {
        $allowedExtensions = $options['allowed_extensions'] ?? array_keys(self::ALLOWED_MIME_MAP);
        $maxSizeKb = $options['max_size_kb'] ?? 10240;

        $this->validateUploadedFile($file, $allowedExtensions, $maxSizeKb);

        $disk = $options['disk'] ?? config('filesystems.default', 'private');
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $storedName = Str::uuid()->toString().'.'.$extension;
        $directory = trim($options['directory'] ?? 'attachments/'.now()->format('Y/m'), '/');
        $storagePath = $file->storeAs($directory, $storedName, $disk);

        $attachment = AttachmentRepository::create([
            'site_id' => $options['site_id'] ?? $this->resolveSiteId($attachable),
            'media_folder_id' => $options['media_folder_id'] ?? null,
            'media_category_id' => $options['media_category_id'] ?? null,
            'attachable_type' => $attachable->getMorphClass(),
            'attachable_id' => $attachable->getKey(),
            'purpose' => $options['purpose'] ?? null,
            'original_name' => $file->getClientOriginalName(),
            'stored_name' => $storedName,
            'storage_disk' => $disk,
            'storage_path' => $storagePath,
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'file_extension' => $extension,
            'file_size' => $file->getSize(),
            'checksum_sha256' => hash_file('sha256', $file->getRealPath()),
            'metadata' => $options['metadata'] ?? null,
            'uploaded_by' => $actorId,
            'uploaded_at' => now(),
        ]);

        return $attachment->fresh(['site', 'uploader', 'mediaCategory']);
    }

    public function canDownload(User $user, Attachment $attachment): bool
    {
        return true;
    }

    public function logDownload(Attachment $attachment, User $user, Request $request): void
    {
        FileDownloadLogRepository::create([
            'user_id' => $user->id,
            'attachment_id' => $attachment->id,
            'downloaded_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 65535, ''),
        ]);
    }

    public function downloadResponse(Attachment $attachment, bool $inline = false): StreamedResponse
    {
        $disposition = $inline ? 'inline' : 'attachment';

        return Storage::disk($attachment->storage_disk)->download(
            $attachment->storage_path,
            $attachment->original_name,
            [
                'Content-Type' => $attachment->mime_type,
                'Content-Disposition' => HeaderUtils::makeDisposition(
                    $disposition,
                    $attachment->original_name
                ),
            ]
        );
    }

    public function temporaryUrl(Attachment $attachment, CarbonInterface $expiresAt, array $parameters = []): string
    {
        $disk = Storage::disk($attachment->storage_disk);

        if (method_exists($disk, 'temporaryUrl') && $attachment->storage_disk === 's3') {
            return $disk->temporaryUrl($attachment->storage_path, $expiresAt);
        }

        return URL::temporarySignedRoute(
            'admin.attachments.download',
            $expiresAt,
            array_merge(['attachment' => $attachment->id], $parameters)
        );
    }

    public function delete(Attachment $attachment): void
    {
        $disk = Storage::disk($attachment->storage_disk);

        if ($disk->exists($attachment->storage_path)) {
            $disk->delete($attachment->storage_path);
        }

        $attachment->delete();
    }

    /**
     * @param  array<int, string>  $allowedExtensions
     */
    private function validateUploadedFile(UploadedFile $file, array $allowedExtensions, int $maxSizeKb): void
    {
        Validator::make(
            ['file' => $file],
            ['file' => ['required', 'file', 'max:'.$maxSizeKb]]
        )->validate();

        $extension = strtolower((string) $file->getClientOriginalExtension());
        $mimeType = strtolower((string) ($file->getMimeType() ?: $file->getClientMimeType()));

        $normalizedAllowedExtensions = collect($allowedExtensions)
            ->map(fn (string $value): string => strtolower($value))
            ->values()
            ->all();

        if (! in_array($extension, $normalizedAllowedExtensions, true)) {
            abort(Response::HTTP_UNPROCESSABLE_ENTITY, 'Unsupported attachment extension.');
        }

        $allowedMimeTypes = collect($normalizedAllowedExtensions)
            ->flatMap(fn (string $value): array => self::ALLOWED_MIME_MAP[$value] ?? [])
            ->unique()
            ->values()
            ->all();

        if ($allowedMimeTypes !== [] && ! in_array($mimeType, $allowedMimeTypes, true)) {
            abort(Response::HTTP_UNPROCESSABLE_ENTITY, 'Unsupported attachment file type.');
        }
    }

    private function resolveSiteId(Model $attachable): ?int
    {
        if ($attachable instanceof Site) {
            return (int) $attachable->id;
        }

        if ($attachable instanceof Project) {
            return null;
        }

        if (isset($attachable->site_id) && filled($attachable->site_id)) {
            return (int) $attachable->site_id;
        }

        if ($attachable instanceof Employee) {
            return $attachable->assigned_site_id ? (int) $attachable->assigned_site_id : null;
        }

        if ($attachable instanceof Equipment) {
            return $attachable->assigned_site_id ? (int) $attachable->assigned_site_id : null;
        }

        if ($attachable instanceof EquipmentMovement) {
            return $attachable->destination_site_id
                ? (int) $attachable->destination_site_id
                : ($attachable->source_site_id ? (int) $attachable->source_site_id : null);
        }

        if ($attachable instanceof EquipmentMaintenanceRecord) {
            return $attachable->site_id ? (int) $attachable->site_id : ($attachable->equipment?->assigned_site_id ? (int) $attachable->equipment->assigned_site_id : null);
        }

        if ($attachable instanceof ProgressReport) {
            return (int) $attachable->site_id;
        }

        if ($attachable instanceof PurchaseReceipt) {
            return (int) $attachable->site_id;
        }

        if ($attachable instanceof MaterialTransfer) {
            return (int) $attachable->destination_site_id;
        }

        return null;
    }


}
