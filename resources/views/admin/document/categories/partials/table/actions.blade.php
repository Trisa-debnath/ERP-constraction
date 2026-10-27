@if (auth()->user()?->canManageDocumentCategories())
    <div class="flex justify-end">
        <a href="{{ route('admin.documents.categories.edit', $category) }}" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-4 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
            {{ __('Edit') }}
        </a>
    </div>
@endif
