<div class="flex items-start gap-3">
    <span class="mt-0.5 inline-flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl {{ $notification->read_at ? 'bg-[#F8FAFC] text-[#64748B]' : 'bg-[#FFF1CC] text-[#B45309]' }}">
        <i class="fa-regular fa-bell text-sm"></i>
    </span>
    <div class="min-w-0">
        <p class="text-sm font-semibold text-[#0F172A] leading-5">{{ $notification->title }}</p>
        <p class="mt-1 text-xs text-[#64748B] leading-5 line-clamp-2">{{ $notification->message }}</p>
        @if (filled(data_get($notification->data, 'url')))
            <a href="{{ data_get($notification->data, 'url') }}" class="mt-1 inline-flex items-center text-xs font-medium text-[#0F766E] hover:text-[#0b5f58]">
                {{ __('Open Record') }} &rarr;
            </a>
        @endif
    </div>
</div>
