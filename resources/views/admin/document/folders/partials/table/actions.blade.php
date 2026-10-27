<div class="inline-flex items-center gap-2">
    @can('admin.documents.folders.update')
        <a href="{{ route('admin.documents.folders.edit', $folder) }}" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-4 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
            {{ __('Edit') }}
        </a>
    @endcan
    @can('admin.documents.folders.store')
        <a href="{{ route('admin.documents.folders.create', ['site_id' => $folder->site_id, 'parent_id' => $folder->id]) }}" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-4 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
            {{ __('Child') }}
        </a>
    @endcan
</div>
