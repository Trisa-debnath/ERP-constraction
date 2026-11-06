@props([
    'href' => '#',
    'title',
    'active' => false,
])

<li>
    <a href="{{ $href }}" class="sublink-item {{ $active ? 'active' : '' }}">
        <span class="submenu-dot"></span>
        <span class="truncate">{{ $title }}</span>
    </a>
</li>
