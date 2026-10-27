@php
    $colors = [
        'low'      => 'bg-[#F1F5F9] text-[#475467]',
        'normal'   => 'bg-[#EFF6FF] text-[#1D4ED8]',
        'high'     => 'bg-[#FEF3C7] text-[#92400E]',
        'critical' => 'bg-[#FEF2F2] text-[#B91C1C]',
    ];
    $color = $colors[$notification->priority->value] ?? 'bg-[#F1F5F9] text-[#475467]';
@endphp
<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold whitespace-nowrap {{ $color }}">
    {{ str($notification->priority->value)->replace('_', ' ')->title() }}
</span>
