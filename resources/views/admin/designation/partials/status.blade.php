@php
    $status = $designation->status?->value ?? $designation->status;
    $styles = [
        'active' => 'bg-[#ECFDF3] text-[#027A48]',
        'inactive' => 'bg-[#F2F4F7] text-[#344054]',
        'archived' => 'bg-[#FFF7ED] text-[#B45309]',
    ];
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $styles[$status] ?? 'bg-[#F2F4F7] text-[#344054]' }}">
    {{ \App\Enums\RecordStatus::options()[$status] ?? ucfirst((string) $status) }}
</span>
