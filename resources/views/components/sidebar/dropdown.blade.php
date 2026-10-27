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

<li>
    <a href="{{ $href }}" class="{{ $active ? 'active' : '' }} {{ $class }}">
        @if ($iconSrc)
            <img src="{{ $iconSrc }}" alt="">
        @elseif ($icon)
            <i class="{{ $icon }}" aria-hidden="true"></i>
        @endif

        <span>{{ $title }}</span>
    </a>
    
    <!-- Submenu -->
    <ul class="submenu {{ $active ? 'open' : '' }}">
        <div class="submenu-inner mt-1 pl-10 space-y-1">
            {{ $slot }}
        </div>
    </ul>
</li>