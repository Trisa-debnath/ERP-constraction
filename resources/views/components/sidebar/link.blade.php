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
        {{ $slot }}
    </a>
</li>
