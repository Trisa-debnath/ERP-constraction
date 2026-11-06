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
            <img src="{{ $iconSrc }}" alt="" class="menu-icon flex-shrink-0">
        @elseif ($icon)
            <i class="{{ $icon }} menu-icon flex-shrink-0" aria-hidden="true"></i>
        @endif

        <span class="truncate">{{ $title }}</span>
        {{ $slot }}
    </a>
</li>
