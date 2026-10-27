<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\AttachmentDataTable;
use App\Http\Controllers\Controller;
use App\Models\MediaCategory;
use App\Models\MediaFolder;
use App\Modules\Common\Attachments\AttachmentService;
use App\Repositories\MediaCategoryRepository;
use App\Repositories\MediaFolderRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaLibraryController extends Controller
{
    public function __construct(private readonly AttachmentService $attachmentService) {}

    public function index(Request $request, AttachmentDataTable $dataTable)
    {
        $user = auth()->user();

        $filters = [
            'site'     => $request->input('site', ''),
            'category' => $request->input('category', ''),
            'folder'   => $request->input('folder', ''),
            'search'   => $request->input('search', ''),
        ];

        $sites      = SiteRepository::accessibleQuery($user)->select('id', 'site_name')->get();
        $categories = MediaCategory::query()->whereNull('deleted_at')->orderBy('name')->get();
        $folders    = MediaFolder::query()
            ->with('children')
            ->whereNull('parent_id')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        return $dataTable->render('admin.media-library.index', [
            'filters'    => $filters,
            'sites'      => $sites,
            'categories' => $categories,
            'folders'    => $folders,
        ]);
    }

    // ─── Direct upload from Media Library ────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'files'      => ['required', 'array', 'min:1'],
            'files.*'    => ['required', 'file', 'max:10240'],
            'site_id'    => ['required', 'integer', 'exists:sites,id'],
            'category_id' => ['required', 'integer', 'exists:media_categories,id'],
            'folder_id'  => ['nullable', 'integer', 'exists:media_folders,id'],
            'purpose'    => ['required', 'string', 'max:120'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ]);

        SiteRepository::accessibleFindOrFail($request->user(), (int) $request->integer('site_id'));

        $site = \App\Models\Site::query()->findOrFail((int) $request->integer('site_id'));

        $attachments = collect();

        foreach ($request->file('files', []) as $file) {
            $attachments->push($this->attachmentService->storeFor($site, $file, (int) $request->user()->id, [
                'site_id'         => (int) $request->integer('site_id'),
                'media_folder_id' => $request->filled('folder_id') ? (int) $request->integer('folder_id') : null,
                'media_category_id' => (int) $request->integer('category_id'),
                'purpose'         => $request->string('purpose')->toString(),
                'metadata'        => ['notes' => $request->string('notes')->toString() ?: null],
            ]));
        }

        return back()->withSuccess($attachments->count() > 1
            ? __('Files uploaded successfully.')
            : __('File uploaded successfully.'));
    }

    // ─── Folder management ───────────────────────────────────────────────────

    public function folder(Request $request)
    {
        $folders = MediaFolder::query()
            ->with('children')
            ->whereNull('parent_id')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
        $filters = [
            'site'     => $request->input('site', ''),
            'category' => $request->input('category', ''),
            'folder'   => $request->input('folder', ''),
            'search'   => $request->input('search', ''),
        ];

        return view('admin.media-library.folder', [
            'folders' => $folders,
            'filters' => $filters
        ]);
    }
    public function category(Request $request)
    {
        $categories = MediaCategory::query()
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
        $filters = [
            'site'     => $request->input('site', ''),
            'category' => $request->input('category', ''),
            'folder'   => $request->input('folder', ''),
            'search'   => $request->input('search', ''),
        ];

        return view('admin.media-library.category', [
            'categories' => $categories,
            'filters' => $filters
        ]);
    }

    public function storeFolder(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:220'],
            'description' => ['nullable', 'string', 'max:500'],
            'parent_id'   => ['nullable', 'integer', 'exists:media_folders,id'],
        ]);

        $slug = $this->uniqueSlug($request->string('name')->toString());

        MediaFolderRepository::create([
            'name'        => $request->string('name')->toString(),
            'slug'        => $slug,
            'description' => $request->string('description')->toString() ?: null,
            'parent_id'   => $request->filled('parent_id') ? (int) $request->integer('parent_id') : null,
            'system'      => false,
        ]);

        return back()->withSuccess(__('Folder created successfully.'));
    }

    public function updateFolder(Request $request, MediaFolder $mediaFolder)
    {
        abort_if($mediaFolder->system, 403, __('System folders cannot be modified.'));

        $request->validate([
            'name'        => ['required', 'string', 'max:220'],
            'description' => ['nullable', 'string', 'max:500'],
            'parent_id'   => ['nullable', 'integer', 'exists:media_folders,id'],
        ]);

        $mediaFolder->update([
            'name'        => $request->string('name')->toString(),
            'description' => $request->string('description')->toString() ?: null,
            'parent_id'   => $request->filled('parent_id') ? (int) $request->integer('parent_id') : null,
        ]);

        return back()->withSuccess(__('Folder updated successfully.'));
    }

    public function destroyFolder(MediaFolder $mediaFolder)
    {
        abort_if($mediaFolder->system, 403, __('System folders cannot be deleted.'));

        $mediaFolder->delete();

        return back()->withSuccess(__('Folder deleted successfully.'));
    }

    // ─── Category management ─────────────────────────────────────────────────

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'code'        => ['required', 'string', 'max:80', 'unique:media_categories,code'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        MediaCategoryRepository::create([
            'name'        => $request->string('name')->toString(),
            'code'        => Str::slug($request->string('code')->toString()),
            'description' => $request->string('description')->toString() ?: null,
            'system'      => false,
        ]);

        return back()->withSuccess(__('Category created successfully.'));
    }

    public function updateCategory(Request $request, MediaCategory $mediaCategory)
    {
        abort_if($mediaCategory->system, 403, __('System categories cannot be modified.'));

        $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'code'        => ['required', 'string', 'max:80', 'unique:media_categories,code,' . $mediaCategory->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $mediaCategory->update([
            'name'        => $request->string('name')->toString(),
            'code'        => Str::slug($request->string('code')->toString()),
            'description' => $request->string('description')->toString() ?: null,
        ]);

        return back()->withSuccess(__('Category updated successfully.'));
    }

    public function destroyCategory(MediaCategory $mediaCategory)
    {
        abort_if($mediaCategory->system, 403, __('System categories cannot be deleted.'));

        $mediaCategory->delete();

        return back()->withSuccess(__('Category deleted successfully.'));
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i    = 1;

        while (MediaFolder::query()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
