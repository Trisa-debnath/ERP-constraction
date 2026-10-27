<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\DocumentCategoryDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Document\StoreDocumentCategoryRequest;
use App\Http\Requests\Backend\Document\UpdateDocumentCategoryRequest;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DocumentCategoryController extends Controller
{
    private function ensureCanManageCategories(Request $request): void
    {
        abort_unless($request->user()?->canManageDocumentCategories(), 403);
    }

    public function index(DocumentCategoryDataTable $dataTable, Request $request)
    {
        abort(403);
        return $dataTable->render('admin.document.categories.index', [
            'filters' => [
                'search' => $this->queryStringValue($request, 'search'),
                'status' => $this->queryStringValue($request, 'status'),
            ],
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function create()
    {
        $this->ensureCanManageCategories(request());

        return view('admin.document.categories.create', [
            'category' => new DocumentCategory(['status' => RecordStatus::Active]),
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function store(StoreDocumentCategoryRequest $request)
    {
        $category = DocumentCategory::query()->create([
            ...$request->validated(),
            'code' => Str::slug($request->validated('code')),
        ]);

        activity()
            ->causedBy($request->user())
            ->performedOn($category)
            ->event('created')
            ->log('Created document category');

        return to_route('admin.documents.categories.index')->withSuccess(__('Document category created successfully.'));
    }

    public function edit(DocumentCategory $category)
    {
        $this->ensureCanManageCategories(request());

        return view('admin.document.categories.edit', [
            'category' => $category,
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function update(UpdateDocumentCategoryRequest $request, DocumentCategory $category)
    {
        $category->update([
            ...$request->validated(),
            'code' => Str::slug($request->validated('code')),
        ]);

        activity()
            ->causedBy($request->user())
            ->performedOn($category)
            ->event('updated')
            ->log('Updated document category');

        return to_route('admin.documents.categories.index')->withSuccess(__('Document category updated successfully.'));
    }

    private function queryStringValue(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
