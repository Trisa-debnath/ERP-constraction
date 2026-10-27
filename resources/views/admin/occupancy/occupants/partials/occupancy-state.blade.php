@php
    $palette = match ($occupant->occupancy_state) {
        'active' => 'bg-[#ECFDF3] text-[#027A48] border-[#ABEFC6]',
        'former' => 'bg-[#FFF7ED] text-[#C2410C] border-[#FDBA74]',
        default => 'bg-[#F8FAFC] text-[#475467] border-[#D0D5DD]',
    };
@endphp

<span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $palette }}">
    {{ $occupant->occupancyStateLabel() }}
</span>
