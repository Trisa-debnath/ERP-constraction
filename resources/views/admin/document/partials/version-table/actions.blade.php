<div class="flex items-center justify-end gap-2 flex-wrap">
    @can('admin.documents.versions.download')
        <a href="{{ route('admin.documents.versions.download', $version) }}?inline=1" target="_blank" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-3 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
            {{ __('Preview') }}
        </a>
        <a href="{{ route('admin.documents.versions.download', $version) }}" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-3 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
            {{ __('Download') }}
        </a>
    @endcan
</div>
