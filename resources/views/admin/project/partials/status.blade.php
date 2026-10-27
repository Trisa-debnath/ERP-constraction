@php
    $colorMap = [
        'planning' => 'bg-[#EFF6FF] text-[#1D4ED8]',
        'active' => 'bg-[#ECFDF3] text-[#027A48]',
        'on_hold' => 'bg-[#FEF3C7] text-[#B45309]',
        'completed' => 'bg-[#F3E8FF] text-[#7E22CE]',
        'cancelled' => 'bg-[#FEF2F2] text-[#B91C1C]',
    ];
    $statusValue = $project->status?->value ?? (string) $project->status;
@endphp
<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $colorMap[$statusValue] ?? 'bg-[#F1F5F9] text-[#475569]' }}">
    {{ \App\Enums\ProjectStatus::options()[$statusValue] ?? ucfirst($statusValue) }}
</span>
