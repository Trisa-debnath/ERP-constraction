<div class="min-w-0">
    <div class="flex items-center gap-2 flex-wrap">
        <span class="inline-flex items-center rounded-full bg-[#FFF7E8] px-3 py-1 text-xs font-semibold text-[#B45309]">
            {{ __('v:version', ['version' => $version->version_no]) }}
        </span>
        @if ((int) $version->version_no === (int) $document->current_version_no)
            <span class="inline-flex items-center rounded-full bg-[#F0FDF4] px-3 py-1 text-xs font-semibold text-[#15803D]">
                {{ __('Current') }}
            </span>
        @endif
    </div>
    <p class="mt-3 break-all font-semibold text-[#0F1B2D]">{{ $version->original_name }}</p>
    <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('Uploaded by :name', ['name' => $version->uploader?->name ?? __('System')]) }}</p>
</div>
