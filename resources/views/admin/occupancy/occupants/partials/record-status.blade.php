@php
    $status = $occupant->status?->value ?? $occupant->status;
    $palette = match ($status) {
        'active' => 'bg-[#ECFDF3] text-[#027A48] border-[#ABEFC6]',
        'inactive' => 'bg-[#FEF3F2] text-[#B42318] border-[#FECDCA]',
        default => 'bg-[#F8FAFC] text-[#475467] border-[#D0D5DD]',
    };
@endphp

<span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $palette }}">
    {{ str($status)->title()->toString() }}
</span>
