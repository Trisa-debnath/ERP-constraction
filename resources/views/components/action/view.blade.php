@props([
    'url',
    'class' => '',
    'icon' => asset('admin/assets/img/icons/eye-blue.png'),
])

<a href="{{ $url }}" class="{{ $class }} hover:opacity-80 transition-opacity" title="{{ __('View Details') }}" {{ $attributes }}>
    <img src="{{ $icon }}" alt="{{ __('View') }}">
</a>