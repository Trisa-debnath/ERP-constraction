@php
    $colorMap = [
        'planning' => 'bg-[#EFF6FF] text-[#1D4ED8]',
        'active' => 'bg-[#ECFDF3] text-[#027A48]',
        'on_hold' => 'bg-[#FEF3C7] text-[#B45309]',
        'completed' => 'bg-[#F3E8FF] text-[#7E22CE]',
        'cancelled' => 'bg-[#FEF2F2] text-[#B91C1C]',
    ];
    $statusValue = $site->status?->value ?? (string) $site->status;
@endphp
<div class="flex items-center justify-center gap-2 flex-wrap">
    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $colorMap[$statusValue] ?? 'bg-[#F1F5F9] text-[#475569]' }}">
        {{ \App\Enums\ProjectStatus::options()[$statusValue] ?? ucfirst($statusValue) }}
    </span>

    @if ($site->archived_at)
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#F5F3FF] text-[#6D28D9]">
            {{ __('Archived') }}
        </span>
    @endif
</div>
