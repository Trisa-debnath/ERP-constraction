<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\DocumentFolderDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Document\StoreDocumentFolderRequest;
use App\Http\Requests\Backend\Document\UpdateDocumentFolderRequest;
use App\Models\DocumentFolder;
use App\Modules\Documents\Services\DocumentService;
use App\Repositories\DocumentFolderRepository;
use Illuminate\Http\Request;

class DocumentFolderController extends Controller
{
    public function __construct(private readonly DocumentService $documentService) {}

    public function index(DocumentFolderDataTable $dataTable, Request $request)
    {
        abort(403);
        return $dataTable->render('admin.document.folders.index', [
            'filters' => [
                'search' => $this->queryStringValue($request, 'search'),
                'site_id' => $this->queryStringValue($request, 'site_id'),
            ],
            'sites' => $this->documentService->accessibleSites($request->user()),
        ]);
    }

    public function create(Request $request)
    {
        $selectedSiteId = $request->filled('site_id')
            ? (int) $request->integer('site_id')
            : $this->documentService->accessibleSites($request->user())->first()?->id;

        return view('admin.document.folders.create', [
            'sites' => $this->documentService->accessibleSites($request->user()),
            'foldersBySite' => $this->foldersBySite($request->user()),
            'selectedSiteId' => $selectedSiteId,
        ]);
    }

    public function store(StoreDocumentFolderRequest $request)
    {
        $folder = app(DocumentService::class)->createFolder($request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($folder)
            ->event('created')
            ->log('Created document folder');

        return to_route('admin.documents.folders.index', ['site_id' => $folder->site_id])->withSuccess(__('Document folder created successfully.'));
    }

    public function edit(Request $request, DocumentFolder $folder)
    {
        $folder = DocumentFolderRepository::accessibleFindOrFail($request->user(), $folder->id);

        return view('admin.document.folders.edit', [
            'folder' => $folder,
            'sites' => $this->documentService->accessibleSites($request->user()),
            'foldersBySite' => $this->foldersBySite($request->user()),
        ]);
    }

    public function update(UpdateDocumentFolderRequest $request, DocumentFolder $folder)
    {
        $folder = DocumentFolderRepository::accessibleFindOrFail($request->user(), $folder->id);
        $folder = app(DocumentService::class)->updateFolder($folder, $request->validated());

        activity()
            ->causedBy($request->user())
            ->performedOn($folder)
            ->event('updated')
            ->log('Updated document folder');

        return to_route('admin.documents.folders.index', ['site_id' => $folder->site_id])->withSuccess(__('Document folder updated successfully.'));
    }

    public function destroy(Request $request, DocumentFolder $folder)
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

    private function foldersBySite($user)
    {
        return DocumentFolderRepository::accessibleQuery($user)
            ->whereNull('deleted_at')
            ->orderBy('path')
            ->get()
            ->groupBy('site_id')
            ->map(function ($siteFolders) {
                return $siteFolders->map(function (DocumentFolder $folder) {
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
    }

    private function queryStringValue(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
