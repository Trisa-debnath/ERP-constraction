@php
    $colors = [
        'POST'   => 'bg-[#D1FAE5] text-[#065F46]',
        'PUT'    => 'bg-[#DBEAFE] text-[#1E40AF]',
        'PATCH'  => 'bg-[#EDE9FE] text-[#5B21B6]',
        'DELETE' => 'bg-[#FEE2E2] text-[#991B1B]',
        'GET'    => 'bg-[#F1F3F5] text-[#374151]',
    ];
    $cls = $colors[$log->method] ?? 'bg-[#F1F3F5] text-[#374151]';
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $cls }}">
    {{ $log->method }}
</span>
