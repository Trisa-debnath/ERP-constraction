@php
    $currentVersion = $document->currentVersion;
@endphp

<div class="flex items-center justify-end gap-2 flex-wrap">
    <a href="{{ route('admin.documents.show', $document) }}" class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] px-3 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
        <span>{{ __('Open') }}</span>
    </a>
    @can('admin.documents.update')
        <a href="{{ route('admin.documents.edit', $document) }}" class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] px-3 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
            <span>{{ __('Edit') }}</span>
        </a>
    @endcan
    @if ($currentVersion && auth()->user()?->can('admin.documents.versions.download'))
        <a href="{{ route('admin.documents.versions.download', $currentVersion) }}" class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] px-3 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
            <span>{{ __('Download') }}</span>
        </a>
    @endif
</div>
