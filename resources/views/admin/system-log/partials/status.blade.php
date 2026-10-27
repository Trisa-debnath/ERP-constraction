@php
    $code = $log->response_status;
    if ($code >= 200 && $code < 300)      { $cls = 'bg-[#D1FAE5] text-[#065F46]'; }
    elseif ($code >= 300 && $code < 400)  { $cls = 'bg-[#DBEAFE] text-[#1E40AF]'; }
    elseif ($code >= 400 && $code < 500)  { $cls = 'bg-[#FEF3C7] text-[#92400E]'; }
    else                                   { $cls = 'bg-[#FEE2E2] text-[#991B1B]'; }
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $cls }}">
    {{ $code }}
</span>
