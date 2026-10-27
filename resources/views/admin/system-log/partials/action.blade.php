<div>
    <p class="text-[12px] font-semibold text-[#0D1828] leading-tight truncate max-w-[260px]" title="{{ $log->route_name }}">
        {{ $log->route_name ?? __('—') }}
    </p>
    <p class="text-[11px] text-[#8D9BAD] truncate max-w-[260px]" title="{{ $log->url }}">
        {{ $log->url }}
    </p>
</div>
