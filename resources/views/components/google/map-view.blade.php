{{--
    <x-google.map-view
        :lat="$model->latitude"
        :lng="$model->longitude"
        :title="$model->site_name"
        :address="$model->site_address"
        zoom="15"
        height="400px"
        class=""
    />
--}}
@props([
    'lat'     => 23.8103,
    'lng'     => 90.4125,
    'zoom'    => 15,
    'height'  => '400px',
    'class'   => '',
    'title'   => null,
    'address' => null,
    'mapId'   => null,
])
@php
    $lat = (float) $lat;
    $lng = (float) $lng;
    $zoom = (int) $zoom;
    $googleMapsKey = config('services.google.maps_key');
    $resolvedMapId = $mapId ?: 'erp_map_view_' . \Illuminate\Support\Str::random(8);
@endphp

@if (filled($googleMapsKey))
    <iframe
        src="https://www.google.com/maps/embed/v1/place?key={{ $googleMapsKey }}&q={{ $lat }},{{ $lng }}&zoom={{ $zoom }}"
        width="100%"
        style="height: {{ $height }}; border: 0; border-radius: 1rem; display: block;"
        class="w-full {{ $class }}"
        allowfullscreen
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
@else
    @once
        @push('styles')
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.css" />
            <style>
                .erp-leaflet-wrap {
                    position: relative;
                    isolation: isolate;
                    z-index: 1;
                }
                .erp-leaflet-wrap .leaflet-container {
                    font-family: inherit;
                    z-index: 1;
                }
                .erp-leaflet-wrap .leaflet-container img.leaflet-tile,
                .erp-leaflet-wrap .leaflet-container img.leaflet-marker-icon,
                .erp-leaflet-wrap .leaflet-container img.leaflet-marker-shadow {
                    max-width: none !important;
                    max-height: none !important;
                }
                .erp-map-pin-icon {
                    background: transparent;
                    border: none;
                }
            </style>
        @endpush

        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.js"></script>
        @endpush
    @endonce

    <div class="erp-leaflet-wrap relative w-full rounded-2xl border border-[#E2E6EA] overflow-hidden bg-slate-100 {{ $class }}" style="height: {{ $height }};">
        <div id="{{ $resolvedMapId }}" class="w-full h-full"></div>
    </div>

    @push('scripts')
    <script>
    (function () {
        var elId = @json($resolvedMapId);
        var lat = {{ $lat }};
        var lng = {{ $lng }};
        var zoom = {{ $zoom }};
        var titleText = @json($title);
        var addrText = @json($address);

        function waitForLeaflet(cb, attempts) {
            attempts = attempts || 0;
            if (typeof window.L !== 'undefined') {
                cb();
                return;
            }
            if (attempts > 80) return;
            setTimeout(function () { waitForLeaflet(cb, attempts + 1); }, 100);
        }

        function initViewMap() {
            var mapEl = document.getElementById(elId);
            if (!mapEl || mapEl.dataset.erpMapReady === '1') return;
            mapEl.dataset.erpMapReady = '1';

            var map = L.map(mapEl, {
                center: [lat, lng],
                zoom: zoom,
                scrollWheelZoom: false,
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            var pinIcon = L.divIcon({
                className: 'erp-map-pin-icon',
                html: '<div style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;filter:drop-shadow(0 3px 6px rgba(15,23,42,0.35));"><svg width="30" height="30" viewBox="0 0 24 24" fill="none"><path d="M12 2C7.58172 2 4 5.58172 4 10C4 15.25 12 22 12 22C12 22 20 15.25 20 10C20 5.58172 16.4183 2 12 2Z" fill="#2563EB" stroke="#FFFFFF" stroke-width="1.8"/><circle cx="12" cy="10" r="3" fill="#FFFFFF"/></svg></div>',
                iconSize: [32, 32],
                iconAnchor: [16, 30],
            });

            var marker = L.marker([lat, lng], { icon: pinIcon }).addTo(map);

            if (titleText || addrText) {
                var popupWrap = document.createElement('div');
                popupWrap.className = 'text-xs leading-relaxed';
                if (titleText) {
                    var strong = document.createElement('div');
                    strong.className = 'font-bold text-slate-900';
                    strong.textContent = titleText;
                    popupWrap.appendChild(strong);
                }
                if (addrText) {
                    var sub = document.createElement('div');
                    sub.className = 'text-slate-600 mt-0.5';
                    sub.textContent = addrText;
                    popupWrap.appendChild(sub);
                }
                marker.bindPopup(popupWrap).openPopup();
            }

            setTimeout(function () { map.invalidateSize(); }, 250);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                waitForLeaflet(initViewMap);
            });
        } else {
            waitForLeaflet(initViewMap);
        }
    })();
    </script>
    @endpush
@endif
