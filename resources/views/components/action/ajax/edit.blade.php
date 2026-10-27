@props([
    'url',
    'class' => 'js-edit-btn', // Generic class for your JS to hook into
    'icon' => asset('admin/assets/img/icons/edit.png'),
])

<button type="button" class="{{ $class }} hover:opacity-80 transition-opacity" data-url="{{ $url }}" title="{{ __('Edit') }}" {{ $attributes }}>
    <img src="{{ $icon }}" alt="{{ __('Edit') }}">
</button>