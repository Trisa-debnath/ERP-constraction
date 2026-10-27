@props([
    'mapId'      => 'map-live',
    'latFieldId' => 'latitude-field',
    'lngFieldId' => 'longitude-field',
    'addrFieldId'=> 'address-field',
    'defaultLat' => 23.8103,
    'defaultLng' => 90.4125,
    'height'     => '400px',
])
@php
    $defaultLat = (float) $defaultLat;
    $defaultLng = (float) $defaultLng;
    $initFn     = 'initYoolaMap_' . preg_replace('/[^a-zA-Z0-9]/', '_', $mapId);
    $googleMapsKey = config('services.google.maps_key');
    $searchId   = $mapId . '_search';
@endphp

<div style="position: relative; width: 100%; height: {{ $height }}; border-radius: 1rem; overflow: hidden;">
    <input
        id="{{ $searchId }}"
        type="text"
        placeholder="{{ __('Search location…') }}"
        style="position: absolute; top: 12px; left: 12px; right: 12px; z-index: 5; width: auto; height: 44px; padding: 0 16px; border: 0; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); font-size: 14px; outline: none;"
    />
    <div id="{{ $mapId }}" style="height: 100%; width: 100%; border-radius: 1rem;"></div>
</div>

@push('scripts')
<script>
(function () {
    var defaultLat = {{ $defaultLat }};
    var defaultLng = {{ $defaultLng }};
    var mapId      = '{{ $mapId }}';
    var latFldId   = '{{ $latFieldId }}';
    var lngFldId   = '{{ $lngFieldId }}';
    var addrFldId  = '{{ $addrFieldId }}';
    var searchId   = '{{ $searchId }}';

    function waitForGoogle() {
        return new Promise(function (resolve) {
            if (typeof google !== 'undefined' && google.maps && google.maps.importLibrary) {
                resolve();
                return;
            }
            var interval = setInterval(function () {
                if (typeof google !== 'undefined' && google.maps && google.maps.importLibrary) {
                    clearInterval(interval);
                    resolve();
                }
            }, 200);
        });
    }

    async function {{ $initFn }}() {
        await waitForGoogle();
        const { Map }                = await google.maps.importLibrary('maps');
        const { Geocoder }           = await google.maps.importLibrary('geocoding');
        const { AdvancedMarkerElement } = await google.maps.importLibrary('marker');
        const { Autocomplete }       = await google.maps.importLibrary('places');

        var latField  = document.getElementById(latFldId);
        var lngField  = document.getElementById(lngFldId);
        var addrField = document.getElementById(addrFldId);
        var mapEl     = document.getElementById(mapId);
        var searchEl  = document.getElementById(searchId);

        if (!mapEl) return;

        if (latField && latField.value && parseFloat(latField.value) !== 0) {
            defaultLat = parseFloat(latField.value);
        }
        if (lngField && lngField.value && parseFloat(lngField.value) !== 0) {
            defaultLng = parseFloat(lngField.value);
        }

        var map = new Map(mapEl, {
            center:            { lat: defaultLat, lng: defaultLng },
            zoom:              13,
            mapId:             'DEMO_MAP_ID',
            mapTypeControl:    false,
            streetViewControl: false,
            fullscreenControl: true,
        });

        window.__yoolaMapInstances = window.__yoolaMapInstances || {};
        window.__yoolaMapInstances[mapId] = map;

        var marker = new AdvancedMarkerElement({
            map:          map,
            position:     { lat: defaultLat, lng: defaultLng },
            gmpDraggable: true,
        });

        var geocoder = new Geocoder();

        if (latField) latField.value = defaultLat.toFixed(6);
        if (lngField) lngField.value = defaultLng.toFixed(6);

        function setLocation(lat, lng, doReverse) {
            lat = parseFloat(parseFloat(lat).toFixed(6));
            lng = parseFloat(parseFloat(lng).toFixed(6));
            marker.position = { lat: lat, lng: lng };
            map.panTo({ lat: lat, lng: lng });
            map.setZoom(15);
            if (latField) latField.value = lat.toFixed(6);
            if (lngField) lngField.value = lng.toFixed(6);
            if (doReverse) {
                geocoder.geocode({ location: { lat: lat, lng: lng } }, function (results, status) {
                    if (status === 'OK' && results[0] && addrField) {
                        addrField.value = results[0].formatted_address;
                    }
                });
            }
        }

        marker.addListener('dragend', function () {
            var pos = marker.position;
            setLocation(pos.lat, pos.lng, true);
        });

        if (addrField) {
            function forwardGeocode() {
                var text = addrField.value.trim();
                if (text.length < 3) return;
                geocoder.geocode({ address: text }, function (results, status) {
                    if (status === 'OK' && results[0]) {
                        var loc = results[0].geometry.location;
                        setLocation(loc.lat(), loc.lng(), false);
                        addrField.value = results[0].formatted_address;
                    }
                });
            }
            addrField.addEventListener('blur', forwardGeocode);
            addrField.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); forwardGeocode(); }
            });
        }

        map.addListener('click', function (e) {
            setLocation(e.latLng.lat(), e.latLng.lng(), true);
        });

        if (searchEl) {
            var autocomplete = new Autocomplete(searchEl, {
                types: ['geocode', 'establishment'],
                fields: ['geometry', 'formatted_address', 'name'],
            });

            autocomplete.addListener('place_changed', function () {
                var place = autocomplete.getPlace();
                if (!place.geometry) return;
                var loc = place.geometry.location;
                setLocation(loc.lat(), loc.lng(), false);
                if (addrField) {
                    addrField.value = place.formatted_address || place.name || '';
                }
            });
        }

        var hasCoords = latField && latField.value &&
            latField.value !== '0' && latField.value !== defaultLat.toFixed(6);
        if (!hasCoords && navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (pos) { setLocation(pos.coords.latitude, pos.coords.longitude, true); },
                function () { },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }
    }

    {{ $initFn }}();
})();
</script>
@endpush

@once
    @push('scripts')
    <script>
    (function () {
        var googleMapsKey = @json($googleMapsKey);

        if (!googleMapsKey) return;
        if (document.querySelector('script[data-yoola-maps]')) return;
        var s   = document.createElement('script');
        s.src   = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(googleMapsKey) + '&loading=async&libraries=geocoding,marker,geometry,places';
        s.async = true;
        s.defer = true;
        s.setAttribute('data-yoola-maps', '1');
        document.head.appendChild(s);
    })();
    </script>
    @endpush
@endonce
