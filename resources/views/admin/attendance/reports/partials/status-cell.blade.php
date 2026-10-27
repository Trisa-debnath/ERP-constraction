@php
    $state = $cell['state'] ?? 'future';
    $icon = $cell['icon'] ?? null;
    $text = $cell['text'] ?? null;
    $title = $cell['label'] ?? '—';

    $classes = match ($state) {
        'present' => 'text-[#16A34A] bg-[#F0FDF4]',
        'late' => 'text-[#D97706] bg-[#FFF7ED]',
        'absent' => 'text-[#DC2626] bg-[#FEF2F2]',
        'half_day' => 'text-[#2563EB] bg-[#EFF6FF]',
        'leave' => 'text-[#7C3AED] bg-[#F5F3FF]',
        'holiday', 'weekend' => 'text-[#CA8A04] bg-[#FEFCE8]',
        'on_duty' => 'text-[#0F766E] bg-[#F0FDFA]',
        default => 'text-[#94A3B8] bg-transparent',
    };
@endphp

<div class="flex items-center justify-center" title="{{ $title }}">
    @if ($icon)
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full {{ $classes }}">
            <i class="fa {{ $icon }}"></i>
        </span>
    @elseif ($text)
        <span class="inline-flex min-w-[2rem] items-center justify-center rounded-full px-2 py-1 text-[11px] font-semibold {{ $classes }}">
            {{ $text }}
        </span>
    @else
        <span class="text-sm font-medium text-[#94A3B8]">-</span>
    @endif
</div>
