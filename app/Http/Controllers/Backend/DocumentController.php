<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\DocumentAccessLogDataTable;
use App\DataTables\DocumentDataTable;
use App\DataTables\DocumentVersionDataTable;
use App\Enums\AttachmentVisibility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Document\StoreDocumentFolderRequest;
use App\Http\Requests\Backend\Document\StoreDocumentRequest;
use App\Http\Requests\Backend\Document\StoreDocumentVersionRequest;
use App\Http\Requests\Backend\Document\UpdateDocumentFolderRequest;
use App\Http\Requests\Backend\Document\UpdateDocumentRequest;
use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\DocumentVersion;
use App\Models\FileDownloadLog;
use App\Modules\Documents\Filters\DocumentFilter;
use App\Modules\Documents\Services\DocumentService;
use App\Repositories\DocumentCategoryRepository;
use App\Repositories\DocumentFolderRepository;
use App\Repositories\DocumentRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(DocumentDataTable $dataTable, Request $request)
    {
        abort(403);
        $filters = $this->filterState($request);
        $selectedSiteId = $this->resolveSelectedSiteId($request);

        $documentsQuery = (new DocumentFilter($filters))
            ->apply(
                DocumentRepository::accessibleQuery($request->user())
                    ->latest()
            );

        $sites = app(DocumentService::class)->accessibleSites($request->user());
        $categories = DocumentCategoryRepository::query()->orderBy('name')->get();
        $folders = app(DocumentService::class)->treeForSite($selectedSiteId, $request->user());
        $selectedFolder = $filters['folder'] && $filters['folder'] !== 'root'
            ? DocumentFolderRepository::accessibleQuery($request->user())->find($filters['folder'])
            : null;
        $creatorOptions = UserRepository::query()->orderBy('name')->get();
        $visibilityOptions = AttachmentVisibility::options();

        return $dataTable->render('admin.document.index', [
            'documentCount' => (clone $documentsQuery)->count(),
            'sites' => $sites,
            'categories' => $categories,
            'folders' => $folders,
            'selectedFolder' => $selectedFolder,
            'selectedSiteId' => $selectedSiteId,
            'filters' => $filters,
            'creatorOptions' => $creatorOptions,
            'visibilityOptions' => $visibilityOptions,
        ]);
    }

    public function create(Request $request)
    {
        $selectedSiteId = $this->resolveSelectedSiteId($request);

        return view('admin.document.create', $this->documentFormContext(
            $request,
            selectedSiteId: $selectedSiteId
        ));
    }

    public function show(
        Request $request,
        Document $document,
        DocumentVersionDataTable $versionsDataTable,
        DocumentAccessLogDataTable $accessLogsDataTable
    ) {
        $document = DocumentRepository::accessibleFindOrFail($request->user(), $document->id);
        abort_unless(
            $request->user()->canViewAllDocuments()
                || $request->user()->siteAccesses()
                    ->where('site_id', $document->site_id)
                    ->exists(),
            404
        );

        $document->load([
            'site.project',
            'folder.parent',
            'category',
            'creator',
            'updater',
            'currentVersion.uploader',
        ])->loadCount('versions');

        $accessLogCount = FileDownloadLog::query()
            ->whereHas('documentVersion', fn ($query) => $query->where('document_id', $document->id))
            ->count();

        $versionsDataTable = $versionsDataTable->forDocument($document);
        $accessLogsDataTable = $accessLogsDataTable->forDocument($document);

        return view('admin.document.show', [
            'document' => $document,
            'categories' => DocumentCategoryRepository::query()->orderBy('name')->get(),
            'folders' => app(DocumentService::class)->treeForSite($document->site_id, $request->user()),
            'sites' => app(DocumentService::class)->accessibleSites($request->user()),
            'visibilityOptions' => AttachmentVisibility::options(),
            'accessLogCount' => $accessLogCount,
            'versionsTable' => $versionsDataTable->html(),
            'versionsTableScripts' => $versionsDataTable->html()->scripts(),
            'accessLogsTable' => $accessLogsDataTable->html(),
            'accessLogsTableScripts' => $accessLogsDataTable->html()->scripts(),
        ]);
    }

    public function versionsTable(DocumentVersionDataTable $dataTable, Request $request, Document $document)
    {
        DocumentRepository::accessibleFindOrFail($request->user(), $document->id);

        return $dataTable->forDocument($document)->ajax();
    }

    public function accessLogsTable(DocumentAccessLogDataTable $dataTable, Request $request, Document $document)
    {
        DocumentRepository::accessibleFindOrFail($request->user(), $document->id);

        return $dataTable->forDocument($document)->ajax();
    }

    public function edit(Request $request, Document $document)
    {
        $document = DocumentRepository::accessibleFindOrFail($request->user(), $document->id);

        return view('admin.document.edit', $this->documentFormContext(
            $request,
            document: $document,
            selectedSiteId: (int) $request->integer('site', $document->site_id)
        ));
    }

    public function storeFolder(StoreDocumentFolderRequest $request)
    {
        $site = app(DocumentService::class)->accessibleSites($request->user())->firstWhere('id', (int) $request->integer('site_id'));
        abort_unless($site, 404);

        if ($request->filled('parent_id')) {
            $parent = DocumentFolderRepository::accessibleFindOrFail($request->user(), (int) $request->integer('parent_id'));
            abort_unless((int) $parent->site_id === (int) $site->id, 404);
        }

        $folder = app(DocumentService::class)->createFolder($request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($folder)
            ->event('created')
            ->log('Created document folder');

        return back()->withSuccess(__('Document folder created successfully.'));
    }

    public function updateFolder(UpdateDocumentFolderRequest $request, DocumentFolder $folder)
    {
        $folder = DocumentFolderRepository::accessibleFindOrFail($request->user(), $folder->id);
        $folder = app(DocumentService::class)->updateFolder($folder, $request->validated());

        activity()
            ->causedBy($request->user())
            ->performedOn($folder)
            ->event('updated')
            ->log('Updated document folder');

        return back()->withSuccess(__('Document folder updated successfully.'));
    }

    public function destroyFolder(Request $request, DocumentFolder $folder)
    {
        $folder = DocumentFolderRepository::accessibleFindOrFail($request->user(), $folder->id);
        app(DocumentService::class)->archiveFolder($folder);

        activity()
            ->causedBy($request->user())
            ->performedOn($folder)
            ->event('archived')
            ->log('Archived document folder');

        return back()->withSuccess(__('Document folder archived successfully.'));
    }

    public function store(StoreDocumentRequest $request)
    {
        $site = app(DocumentService::class)->accessibleSites($request->user())->firstWhere('id', (int) $request->integer('site_id'));
        abort_unless($site, 404);

        if ($request->filled('folder_id')) {
            $folder = DocumentFolderRepository::accessibleFindOrFail($request->user(), (int) $request->integer('folder_id'));
            abort_unless((int) $folder->site_id === (int) $request->integer('site_id'), 404);
        }

        $document = app(DocumentService::class)->createDocument($request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($document)
            ->event('created')
            ->withProperties(['document_number' => $document->document_number])
            ->log('Created site document');

        return to_route('admin.documents.show', $document)->withSuccess(__('Document created successfully.'));
    }

    public function update(UpdateDocumentRequest $request, Document $document)
    {
        $document = DocumentRepository::accessibleFindOrFail($request->user(), $document->id);
        $site = app(DocumentService::class)->accessibleSites($request->user())->firstWhere('id', (int) $request->integer('site_id'));
        abort_unless($site, 404);

        if ($request->filled('folder_id')) {
            $folder = DocumentFolderRepository::accessibleFindOrFail($request->user(), (int) $request->integer('folder_id'));
            abort_unless((int) $folder->site_id === (int) $request->integer('site_id'), 404);
        }

        $document = app(DocumentService::class)->updateDocument($document, $request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($document)
            ->event('updated')
            ->log('Updated site document');

        return back()->withSuccess(__('Document details updated successfully.'));
    }

    public function storeVersion(StoreDocumentVersionRequest $request, Document $document)
    {
        if ($document->archived_at) {
            return back()->withErrors(__('Document is archived.'));
        }
        $document = DocumentRepository::accessibleFindOrFail($request->user(), $document->id);
        $document = app(DocumentService::class)->storeNewVersion(
            $document,
            $request->file('file'),
            (int) $request->user()->id,
            $request->string('change_notes')->toString() ?: null
        );

        activity()
            ->causedBy($request->user())
            ->performedOn($document)
            ->event('version-uploaded')
            ->withProperties(['current_version_no' => $document->current_version_no])
            ->log('Uploaded new document version');

        return back()->withSuccess(__('New document version uploaded successfully.'));
    }

    public function archive(Request $request, Document $document)
    {
        $document = DocumentRepository::accessibleFindOrFail($request->user(), $document->id);
        $document = app(DocumentService::class)->archiveDocument($document, (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($document)
            ->event('archived')
            ->withProperties(['archived_at' => $document->archived_at])
            ->log($document->archived_at ? 'Archived site document' : 'Restored site document');

        return back()->withSuccess(__('Document archive status updated successfully.'));
    }

    public function downloadVersion(Request $request, DocumentVersion $version)
    {
        $version->loadMissing('document');
        abort_unless(app(DocumentService::class)->canDownload($request->user(), $version), 403);

        app(DocumentService::class)->logDownload($version, $request->user(), $request);

        return app(DocumentService::class)->downloadResponse(
            $version,
            $request->boolean('inline')
        );
    }

    private function resolveSelectedSiteId(Request $request): ?int
    {
        if ($request->filled('site')) {
            return (int) $request->integer('site');
        }

        $firstSite = app(DocumentService::class)->accessibleSites($request->user())->first();

        return $firstSite?->id;
    }

    private function filterState(Request $request): array
    {
        return [
            'search' => $this->queryStringValue($request, 'search'),
            'site' => $this->queryStringValue($request, 'site'),
            'folder' => $this->queryStringValue($request, 'folder'),
            'category' => $this->queryStringValue($request, 'category'),
            'creator' => $this->queryStringValue($request, 'creator'),
            'date_from' => $this->queryStringValue($request, 'date_from'),
            'date_to' => $this->queryStringValue($request, 'date_to'),
            'archived' => $this->queryStringValue($request, 'archived', 'no'),
        ];
    }

    private function documentFormContext(Request $request, ?Document $document = null, ?int $selectedSiteId = null): array
    {
        $sites = app(DocumentService::class)->accessibleSites($request->user());
        $selectedSiteId ??= $document?->site_id ?? $sites->first()?->id;

        $foldersBySite = DocumentFolderRepository::accessibleQuery($request->user())
            ->whereNull('deleted_at')
            ->orderBy('path')
            ->get()
            ->groupBy('site_id')
            ->map(function ($siteFolders) {
                return $siteFolders->map(function ($folder) {
                    $level = substr_count((string) $folder->path, '/');

                    return [
                        'id' => $folder->id,
                        'name' => $folder->name,
                        'path' => $folder->path,
                        'label' => str_repeat('— ', $level).$folder->name,
                        'level' => $level,
                    ];
                })->values();
            });

        return [
            'document' => $document,
            'sites' => $sites,
            'categories' => DocumentCategoryRepository::query()->orderBy('name')->get(),
            'visibilityOptions' => AttachmentVisibility::options(),
            'selectedSiteId' => $selectedSiteId,
            'folders' => $foldersBySite->get($selectedSiteId, collect()),
            'foldersBySite' => $foldersBySite,
        ];
    }

    private function queryStringValue(Request $request, string $key, string $default = ''): string
    {
        $value = $request->query($key, $default);

        return is_scalar($value) ? (string) $value : $default;
    }
}
