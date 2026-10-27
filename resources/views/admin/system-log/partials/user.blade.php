<div class="flex items-center gap-2">
    <div class="w-7 h-7 rounded-full bg-[#F1F3F5] flex items-center justify-center shrink-0">
        <i class="fa-solid fa-user text-[10px] text-[#8D9BAD]"></i>
    </div>
    <div>
        <p class="text-[13px] font-semibold text-[#0D1828] leading-tight">{{ $log->user?->name ?? __('System') }}</p>
        <p class="text-[11px] text-[#8D9BAD]">{{ $log->user_type ?? __('—') }}</p>
    </div>
</div>
