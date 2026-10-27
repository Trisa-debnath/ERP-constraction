@props([
    'url',
    'class' => 'js-view-btn',
    'icon' => asset('admin/assets/img/icons/eye-blue.png'),
])

<button type="button" class="{{ $class }} hover:opacity-80 transition-opacity" data-url="{{ $url }}" title="{{ __('View Details') }}" {{ $attributes }}>
    <img src="{{ $icon }}" alt="{{ __('View') }}">
</button>