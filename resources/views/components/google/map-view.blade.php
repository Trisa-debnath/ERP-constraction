{{--
    <x-google.map-view
        :lat="$model->latitude"
        :lng="$model->longitude"
        zoom="15"
        height="400px"
        class=""
    />
--}}
@props([
    'lat'    => 23.8103,
    'lng'    => 90.4125,
    'zoom'   => 15,
    'height' => '400px',
    'class'  => '',
])
@php
    $lat  = (float) $lat;
    $lng  = (float) $lng;
    $zoom = (int) $zoom;
@endphp
<iframe
    src="https://www.google.com/maps/embed/v1/place?key={{ config('services.google.maps_key') }}&q={{ $lat }},{{ $lng }}&zoom={{ $zoom }}"
    width="100%"
    style="height: {{ $height }}; border: 0; border-radius: 1rem; display: block;"
    class="w-full {{ $class }}"
    allowfullscreen
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
</iframe>
