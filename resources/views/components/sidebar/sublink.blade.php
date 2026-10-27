@props([
    'href' => '#',
    'title',
    'active' => false,
])

<li>
    {{-- Added the 'active' class to the condition --}}
    <a href="{{ $href }}" class="text-sm transition-colors {{ $active ? 'active text-[#0F1B2D] font-medium' : 'text-[#8D9BAD] hover:text-[#0F1B2D]' }}">
        {{ $title }}
    </a>
</li>