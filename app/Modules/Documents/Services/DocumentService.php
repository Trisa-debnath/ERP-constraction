<?php

namespace App\Modules\Documents\Services;

use App\Enums\AttachmentVisibility;
use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\DocumentVersion;
use App\Models\Site;
use App\Models\User;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Repositories\DocumentFolderRepository;
use App\Repositories\DocumentRepository;
use App\Repositories\DocumentVersionRepository;
use App\Repositories\FileDownloadLogRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentService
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

    public function createFolder(array $data, int $actorId): DocumentFolder
    {
        return DB::transaction(function () use ($data, $actorId) {
            $folder = DocumentFolderRepository::create([
                'site_id' => $data['site_id'],
                'parent_id' => $data['parent_id'] ?? null,
                'name' => $data['name'],
                'created_by' => $actorId,
            ]);

            $folder->update([
                'path' => $this->buildFolderPath($folder),
            ]);

            return $folder->fresh(['site.project', 'parent', 'children']);
        });
    }

    public function updateFolder(DocumentFolder $folder, array $data): DocumentFolder
    {
        return DB::transaction(function () use ($folder, $data) {
            $folder->update([
                'name' => $data['name'],
            ]);

            $this->refreshFolderPathRecursively($folder->fresh(['parent', 'children']));

            return $folder->fresh(['site.project', 'parent', 'children']);
        });
    }

    public function archiveFolder(DocumentFolder $folder): void
    {
        $hasChildren = $folder->children()->whereNull('deleted_at')->exists();
        $hasDocuments = $folder->documents()->whereNull('deleted_at')->whereNull('archived_at')->exists();

        abort_if($hasChildren || $hasDocuments, Response::HTTP_UNPROCESSABLE_ENTITY, 'Archive or move child folders and live documents first.');

        $folder->delete();
    }

    /**
     * @return Collection<int, Site>
     */
    public function accessibleSites(User $user): Collection
    {
        $query = $user->canViewAllDocuments()
            ? SiteRepository::queryWithRelations()
            : SiteRepository::accessibleQuery($user);

        return $query->orderBy('site_name')->get();
    }

    public function createDocument(array $data, int $actorId): Document
    {
        return DB::transaction(function () use ($data, $actorId) {
            $site = Site::query()->findOrFail($data['site_id']);
            $documentNumber = app(DocumentNumberService::class)->next(
                type: 'site-document',
                scope: 'site-'.$site->id,
                prefix: $site->site_code ?: 'DOC'
            );

            $document = DocumentRepository::create([
                'site_id' => $site->id,
                'folder_id' => $data['folder_id'] ?? null,
                'category_id' => $data['category_id'],
                'document_number' => $documentNumber,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'current_version_no' => 1,
                'visibility' => $this->normalizeVisibility($data['visibility'] ?? AttachmentVisibility::SiteUsers),
                'is_locked' => (bool) ($data['is_locked'] ?? false),
                'created_by' => $actorId,
                'updated_by' => $actorId,
            ]);

            $this->storeVersionRecord(
                $document,
                $data['file'],
                $actorId,
                1,
                $data['change_notes'] ?? 'Initial upload'
            );

            return $document->fresh(['site.project', 'folder.parent', 'category', 'creator', 'updater', 'currentVersion.uploader']);
        });
    }

    public function updateDocument(Document $document, array $data, int $actorId): Document
    {
        return DB::transaction(function () use ($document, $data, $actorId) {
            $document->update([
                'site_id' => $data['site_id'],
                'folder_id' => $data['folder_id'] ?? null,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'visibility' => $this->normalizeVisibility($data['visibility'] ?? $document->visibility),
                'is_locked' => (bool) ($data['is_locked'] ?? false),
                'updated_by' => $actorId,
            ]);

            return $document->fresh(['site.project', 'folder.parent', 'category', 'creator', 'updater', 'currentVersion.uploader']);
        });
    }

    public function archiveDocument(Document $document, int $actorId): Document
    {
        $document->update([
            'archived_at' => $document->archived_at ? null : now(),
            'updated_by' => $actorId,
        ]);

        return $document->fresh(['site.project', 'folder.parent', 'category', 'creator', 'updater', 'currentVersion.uploader']);
    }

    public function storeNewVersion(Document $document, UploadedFile $file, int $actorId, ?string $changeNotes = null): Document
    {
        abort_if($document->is_locked, Response::HTTP_UNPROCESSABLE_ENTITY, 'This document is locked and cannot receive new versions.');

        return DB::transaction(function () use ($document, $file, $actorId, $changeNotes) {
            $lockedDocument = Document::query()->lockForUpdate()->findOrFail($document->id);
            $nextVersionNo = (int) $lockedDocument->versions()->max('version_no') + 1;

            $this->storeVersionRecord(
                $lockedDocument,
                $file,
                $actorId,
                $nextVersionNo,
                $changeNotes
            );

            $lockedDocument->update([
                'current_version_no' => $nextVersionNo,
                'updated_by' => $actorId,
            ]);

            return $lockedDocument->fresh(['site.project', 'folder.parent', 'category', 'creator', 'updater', 'currentVersion.uploader']);
        });
    }

    public function canDownload(User $user, DocumentVersion $version): bool
    {
        $document = $version->document;

        if ($user->canViewAllDocuments() || (int) $version->uploaded_by === (int) $user->id || (int) $document->created_by === (int) $user->id) {
            return true;
        }

        return match ($document->visibility) {
            AttachmentVisibility::Private => $this->hasDocumentOwnership($user, $document),
            AttachmentVisibility::OrganizationUsers, AttachmentVisibility::PublicLink => true,
            AttachmentVisibility::SiteUsers => Site::query()
                ->whereKey($document->site_id)
                ->whereIn('id', $user->canViewAllDocuments()
                    ? SiteRepository::query()->select('sites.id')
                    : SiteRepository::accessibleQuery($user)->select('sites.id'))
                ->exists(),
        };
    }

    public function logDownload(DocumentVersion $version, User $user, Request $request): void
    {
        FileDownloadLogRepository::create([
            'user_id' => $user->id,
            'document_version_id' => $version->id,
            'downloaded_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 65535, ''),
        ]);
    }

    public function downloadResponse(DocumentVersion $version, bool $inline = false): StreamedResponse
    {
        $disposition = $inline ? 'inline' : 'attachment';

        return Storage::disk($version->storage_disk)->download(
            $version->storage_path,
            $version->original_name,
            [
                'Content-Type' => $version->mime_type,
                'Content-Disposition' => HeaderUtils::makeDisposition($disposition, $version->original_name),
            ]
        );
    }

    /**
     * @return Collection<int, DocumentFolder>
     */
    public function treeForSite(?int $siteId, User $user): Collection
    {
        if (! $siteId) {
            return collect();
        }

        return DocumentFolderRepository::accessibleQuery($user)
            ->where('site_id', $siteId)
            ->whereNull('deleted_at')
            ->orderBy('path')
            ->get();
    }

    private function storeVersionRecord(
        Document $document,
        UploadedFile $file,
        int $actorId,
        int $versionNo,
        ?string $changeNotes = null,
    ): DocumentVersion {
        $this->validateUploadedFile($file, array_keys(self::ALLOWED_MIME_MAP), 15360);

        $extension = strtolower((string) $file->getClientOriginalExtension());
        $storedName = Str::uuid()->toString().'.'.$extension;
        $disk = config('construction.storage.private_disk', 'private');
        $directory = sprintf(
            'documents/site-%s/document-%s/%s',
            $document->site_id ?: 'general',
            $document->id,
            now()->format('Y/m')
        );

        $storagePath = $file->storeAs($directory, $storedName, $disk);

        return DocumentVersionRepository::create([
            'document_id' => $document->id,
            'version_no' => $versionNo,
            'original_name' => $file->getClientOriginalName(),
            'stored_name' => $storedName,
            'storage_disk' => $disk,
            'storage_path' => $storagePath,
            'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
            'file_extension' => $extension,
            'file_size' => $file->getSize(),
            'checksum_sha256' => hash_file('sha256', $file->getRealPath()),
            'change_notes' => $changeNotes,
            'uploaded_by' => $actorId,
            'uploaded_at' => now(),
        ]);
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
        $normalizedAllowedExtensions = collect($allowedExtensions)->map(fn (string $value) => strtolower($value))->values()->all();

        if (! in_array($extension, $normalizedAllowedExtensions, true)) {
            abort(Response::HTTP_UNPROCESSABLE_ENTITY, 'Unsupported document extension.');
        }

        $allowedMimeTypes = collect($normalizedAllowedExtensions)
            ->flatMap(fn (string $value): array => self::ALLOWED_MIME_MAP[$value] ?? [])
            ->unique()
            ->values()
            ->all();

        if ($allowedMimeTypes !== [] && ! in_array($mimeType, $allowedMimeTypes, true)) {
            abort(Response::HTTP_UNPROCESSABLE_ENTITY, 'Unsupported document file type.');
        }
    }

    private function hasDocumentOwnership(User $user, Document $document): bool
    {
        return $document->versions()
            ->where('uploaded_by', $user->id)
            ->exists()
            || (int) $document->updated_by === (int) $user->id;
    }

    private function normalizeVisibility(AttachmentVisibility|string $visibility): string
    {
        return $visibility instanceof AttachmentVisibility ? $visibility->value : $visibility;
    }

    private function buildFolderPath(DocumentFolder $folder): string
    {
        $parentPath = $folder->parent?->path;

        return trim(($parentPath ? $parentPath.'/' : '').$folder->name, '/');
    }

    private function refreshFolderPathRecursively(DocumentFolder $folder): void
    {
        $folder->updateQuietly([
            'path' => $this->buildFolderPath($folder->fresh('parent')),
        ]);

        $folder->children()
            ->whereNull('deleted_at')
            ->get()
            ->each(function (DocumentFolder $child): void {
                $this->refreshFolderPathRecursively($child->fresh('parent'));
            });
    }
}
