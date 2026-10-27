@props([
    'url',
    'class' => '', 
    'icon' => asset('admin/assets/img/icons/edit.png'),
])

<a href="{{ $url }}" class="inline-block hover:opacity-80 transition-opacity {{ $class }}" title="{{ __('Edit') }}" {{ $attributes }}>
    <img src="{{ $icon }}" alt="{{ __('Edit') }}">
</a>