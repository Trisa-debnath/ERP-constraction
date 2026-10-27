@php
    $status = $record->status?->value ?? 'present';
    $classes = match ($status) {
        'present' => 'bg-[#ECFDF3] text-[#027A48]',
        'late' => 'bg-[#FFFAEB] text-[#B54708]',
        'absent' => 'bg-[#FEF3F2] text-[#B42318]',
        'half_day' => 'bg-[#EEF4FF] text-[#3538CD]',
        default => 'bg-[#F2F4F7] text-[#475467]',
    };
@endphp

<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $classes }}">
    {{ \App\Enums\AttendanceStatus::options()[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
</span>
