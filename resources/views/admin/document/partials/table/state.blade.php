<div class="flex items-center gap-2 flex-wrap">
    <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium {{ $document->archived_at ? 'border-[#E9D5FF] bg-[#FAF5FF] text-[#7C3AED]' : 'border-[#DCFCE7] bg-[#F0FDF4] text-[#15803D]' }}">
        {{ $document->archived_at ? __('Archived') : __('Live') }}
    </span>
    <span class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-white px-3 py-1 text-xs font-medium text-[#475467]">
        {{ str($document->visibility->value)->replace('_', ' ')->title() }}
    </span>
    @if ($document->is_locked)
        <span class="inline-flex items-center rounded-full border border-[#FDE68A] bg-[#FFFBEB] px-3 py-1 text-xs font-medium text-[#B45309]">
            {{ __('Locked') }}
        </span>
    @endif
</div>
