@if ($notification->read_at)
    <span class="inline-flex items-center rounded-full bg-[#F1F5F9] px-3 py-1 text-xs font-semibold text-[#475467] whitespace-nowrap">
        {{ __('Read') }}
    </span>
@else
    <span class="inline-flex items-center rounded-full bg-[#FEF3C7] px-3 py-1 text-xs font-semibold text-[#92400E] whitespace-nowrap">
        {{ __('Unread') }}
    </span>
@endif
