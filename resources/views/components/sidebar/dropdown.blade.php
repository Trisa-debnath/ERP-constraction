@props([
    'href' => '#',
    'title',
    'icon' => null,
    'active' => false,
    'class' => '',
])

@php
    $isImageIcon = $icon && (str_contains($icon, '/') || str_contains($icon, '.svg') || str_contains($icon, '.png'));
    $iconSrc = $isImageIcon ? (str_starts_with($icon, 'http') ? $icon : asset($icon)) : null;
@endphp

<li class="{{ $active ? 'dropdown-open' : '' }}">
    <a href="{{ $href }}" class="{{ $active ? 'active' : '' }} {{ $class }} flex items-center justify-between">
        <div class="flex items-center gap-2.5 min-w-0 flex-1">
            @if ($iconSrc)
                <img src="{{ $iconSrc }}" alt="" class="menu-icon flex-shrink-0">
            @elseif ($icon)
                <i class="{{ $icon }} menu-icon flex-shrink-0" aria-hidden="true"></i>
            @endif

            <span class="truncate">{{ $title }}</span>
        </div>
        <svg class="dropdown-chevron transition-transform duration-200 flex-shrink-0 text-[#94A3B8] {{ $active ? 'rotate-180' : '' }}" width="8" height="6" viewBox="0 0 8 6" fill="currentColor" aria-hidden="true">
            <path d="M0.85 1.15C0.68 0.85 0.9 0.5 1.25 0.5H6.75C7.1 0.5 7.32 0.85 7.15 1.15L4.4 5.45C4.22 5.75 3.78 5.75 3.6 5.45L0.85 1.15Z" />
        </svg>
    </a>
    
    <!-- Submenu -->
    <ul class="submenu {{ $active ? 'open' : '' }}">
        <div class="submenu-inner">
            {{ $slot }}
        </div>
    </ul>
</li>
