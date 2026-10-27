@if ($site->archived_at)
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F5F3FF] text-[#6D28D9]">
        {{ __('Archived') }}
    </span>
@else
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $site->is_active ? 'bg-[#ECFDF3] text-[#027A48]' : 'bg-[#FEF2F2] text-[#B91C1C]' }}">
        {{ $site->is_active ? __('Active') : __('Inactive') }}
    </span>
@endif
