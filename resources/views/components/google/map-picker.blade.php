@props([
    'mapId' => 'map-live',
    'latFieldId' => 'latitude-field',
    'lngFieldId' => 'longitude-field',
    'addrFieldId' => 'address-field',
    'statusBadgeId' => null,
    'defaultLat' => 23.8103,
    'defaultLng' => 90.4125,
    'height' => '380px',
])
@php
    $defaultLat = (float) $defaultLat;
    $defaultLng = (float) $defaultLng;
    $safeSuffix = preg_replace('/[^a-zA-Z0-9_]/', '_', $mapId);
    $initFn = 'initErpMap_' . $safeSuffix;
    $googleMapsKey = config('services.google.maps_key');
    $searchId = $mapId . '_search';
    $resultsId = $mapId . '_results';
    $statusTextId = $mapId . '_status';
@endphp

@if (filled($googleMapsKey))
    <div style="position: relative; width: 100%; height: {{ $height }}; border-radius: 1rem; overflow: hidden;">
        <input
            id="{{ $searchId }}"
            type="text"
            placeholder="{{ __('Search location…') }}"
            style="position: absolute; top: 12px; left: 12px; right: 12px; z-index: 5; width: auto; height: 44px; padding: 0 16px; border: 0; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); font-size: 14px; outline: none; background: #fff;"
        />
        <div id="{{ $mapId }}" style="height: 100%; width: 100%; border-radius: 1rem;"></div>
    </div>

    @push('scripts')
    <script>
    (function () {
        var defaultLat = {{ $defaultLat }};
        var defaultLng = {{ $defaultLng }};
        var mapId = @json($mapId);
        var latFldId = @json($latFieldId);
        var lngFldId = @json($lngFieldId);
        var addrFldId = @json($addrFieldId);
        var searchId = @json($searchId);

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
            const { Map } = await google.maps.importLibrary('maps');
            const { Geocoder } = await google.maps.importLibrary('geocoding');
            const { AdvancedMarkerElement } = await google.maps.importLibrary('marker');
            const { Autocomplete } = await google.maps.importLibrary('places');

            var latField = document.getElementById(latFldId);
            var lngField = document.getElementById(lngFldId);
            var addrField = document.getElementById(addrFldId);
            var mapEl = document.getElementById(mapId);
            var searchEl = document.getElementById(searchId);

            if (!mapEl) return;

            var hasInitial = latField && lngField && latField.value !== '' && lngField.value !== '';
            if (hasInitial) {
                defaultLat = parseFloat(latField.value);
                defaultLng = parseFloat(lngField.value);
            }

            var map = new Map(mapEl, {
                center: { lat: defaultLat, lng: defaultLng },
                zoom: hasInitial ? 15 : 13,
                mapId: 'DEMO_MAP_ID',
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true,
            });

            var marker = new AdvancedMarkerElement({
                map: hasInitial ? map : null,
                position: { lat: defaultLat, lng: defaultLng },
                gmpDraggable: true,
            });

            var geocoder = new Geocoder();

            function setLocation(lat, lng, doReverse) {
                lat = parseFloat(parseFloat(lat).toFixed(7));
                lng = parseFloat(parseFloat(lng).toFixed(7));
                marker.map = map;
                marker.position = { lat: lat, lng: lng };
                map.panTo({ lat: lat, lng: lng });
                map.setZoom(15);
                if (latField) latField.value = lat.toFixed(7);
                if (lngField) lngField.value = lng.toFixed(7);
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
            if (!googleMapsKey || document.querySelector('script[data-yoola-maps]')) return;
            var s = document.createElement('script');
            s.src = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(googleMapsKey) + '&loading=async&libraries=geocoding,marker,geometry,places';
            s.async = true;
            s.defer = true;
            s.setAttribute('data-yoola-maps', '1');
            document.head.appendChild(s);
        })();
        </script>
        @endpush
    @endonce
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

    <div class="erp-leaflet-wrap space-y-2.5" data-map-wrapper="{{ $mapId }}">
        {{-- Search & Quick Actions Toolbar --}}
        <div class="flex flex-wrap items-center gap-2">
            <div class="relative flex-1 min-w-[220px]">
                <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    id="{{ $searchId }}"
                    type="text"
                    autocomplete="off"
                    placeholder="{{ __('Search place on map (e.g., Uttara, Banani, Chattogram)…') }}"
                    class="w-full h-10 pl-9 pr-24 rounded-xl border border-[#CBD5E1] bg-white text-sm text-[#0F172A] placeholder:text-slate-400 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition"
                />
                <button
                    type="button"
                    data-map-search-btn="{{ $mapId }}"
                    class="absolute right-1.5 top-1/2 -translate-y-1/2 h-7 px-3 rounded-lg bg-[#0F172A] hover:bg-slate-800 text-white text-xs font-semibold transition">
                    {{ __('Search') }}
                </button>

                <div
                    id="{{ $resultsId }}"
                    class="hidden absolute left-0 right-0 top-full mt-1.5 rounded-xl border border-[#E2E8F0] bg-white shadow-lg max-h-60 overflow-y-auto divide-y divide-[#F1F5F9]"
                    style="z-index: 1100;">
                </div>
            </div>

            <button
                type="button"
                data-map-find-addr="{{ $mapId }}"
                class="h-10 px-3.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-xs font-semibold text-[#334155] inline-flex items-center gap-1.5 transition"
                title="{{ __('Locate typed address on map') }}">
                <i class="fa-solid fa-map-location-dot text-blue-600"></i>
                {{ __('Find Typed Location') }}
            </button>

            <button
                type="button"
                data-map-locate-me="{{ $mapId }}"
                class="h-10 px-3.5 rounded-xl border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-xs font-semibold text-[#334155] inline-flex items-center gap-1.5 transition"
                title="{{ __('Use my current browser location') }}">
                <i class="fa-solid fa-location-crosshairs text-amber-500"></i>
                {{ __('Current Location') }}
            </button>

            <button
                type="button"
                data-map-clear-pin="{{ $mapId }}"
                class="hidden h-10 px-3.5 rounded-xl border border-rose-200 bg-rose-50/70 hover:bg-rose-50 text-xs font-semibold text-rose-700 inline-flex items-center gap-1.5 transition">
                <i class="fa-solid fa-xmark"></i>
                {{ __('Clear Pin') }}
            </button>
        </div>

        {{-- Interactive OpenStreetMap Canvas --}}
        <div class="relative w-full rounded-2xl border border-[#E2E6EA] overflow-hidden bg-slate-100" style="height: {{ $height }};">
            <div id="{{ $mapId }}" class="w-full h-full"></div>

            <div
                id="{{ $statusTextId }}"
                class="pointer-events-none absolute left-3 bottom-3 rounded-lg bg-white/95 backdrop-blur px-3 py-1.5 text-xs font-medium text-[#475467] border border-[#E2E8F0] shadow-sm"
                style="z-index: 1000;">
                {{ __('Click anywhere on the map or search above to fill the location automatically.') }}
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    (function () {
        var mapId = @json($mapId);
        var latFldId = @json($latFieldId);
        var lngFldId = @json($lngFieldId);
        var addrFldId = @json($addrFieldId);
        var statusBadgeId = @json($statusBadgeId);
        var searchId = @json($searchId);
        var resultsId = @json($resultsId);
        var statusTextId = @json($statusTextId);
        var defaultLat = {{ $defaultLat }};
        var defaultLng = {{ $defaultLng }};

        function waitForLeaflet(cb, attempts) {
            attempts = attempts || 0;
            if (typeof window.L !== 'undefined') {
                cb();
                return;
            }
            if (attempts > 80) return;
            setTimeout(function () { waitForLeaflet(cb, attempts + 1); }, 100);
        }

        function {{ $initFn }}() {
            var mapEl = document.getElementById(mapId);
            if (!mapEl || mapEl.dataset.erpMapReady === '1') return;
            mapEl.dataset.erpMapReady = '1';

            var latField = document.getElementById(latFldId);
            var lngField = document.getElementById(lngFldId);
            var addrField = document.getElementById(addrFldId);
            var badgeEl = statusBadgeId ? document.getElementById(statusBadgeId) : null;
            var searchEl = document.getElementById(searchId);
            var resultsEl = document.getElementById(resultsId);
            var statusEl = document.getElementById(statusTextId);
            var searchBtn = document.querySelector('[data-map-search-btn="' + mapId + '"]');
            var findAddrBtn = document.querySelector('[data-map-find-addr="' + mapId + '"]');
            var locateBtn = document.querySelector('[data-map-locate-me="' + mapId + '"]');
            var clearBtn = document.querySelector('[data-map-clear-pin="' + mapId + '"]');

            var parsedLat = latField && latField.value !== '' ? parseFloat(latField.value) : NaN;
            var parsedLng = lngField && lngField.value !== '' ? parseFloat(lngField.value) : NaN;
            var hasInitialPin = !isNaN(parsedLat) && !isNaN(parsedLng);

            var centerLat = hasInitialPin ? parsedLat : defaultLat;
            var centerLng = hasInitialPin ? parsedLng : defaultLng;

            var map = L.map(mapEl, {
                center: [centerLat, centerLng],
                zoom: hasInitialPin ? 15 : 12,
                zoomControl: false,
            });

            L.control.zoom({ position: 'bottomright' }).addTo(map);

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

            var marker = null;

            function setStatus(text, isPinned) {
                if (statusEl) statusEl.textContent = text;
                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', !isPinned);
                }
                if (badgeEl) {
                    badgeEl.textContent = isPinned ? @json(__('Pinned on map')) : @json(__('Optional map pin'));
                    badgeEl.className = isPinned
                        ? 'inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 border border-emerald-200'
                        : 'inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-medium text-[#475467] border border-[#E2E8F0]';
                }
            }

            function writeAddressField(label) {
                if (!addrField || !label) return;
                addrField.value = label;
                addrField.dispatchEvent(new Event('input', { bubbles: true }));
                addrField.dispatchEvent(new Event('change', { bubbles: true }));
            }

            function ensureMarker(lat, lng) {
                if (!marker) {
                    marker = L.marker([lat, lng], { icon: pinIcon, draggable: true }).addTo(map);
                    marker.on('dragend', function () {
                        var pos = marker.getLatLng();
                        applyPin(pos.lat, pos.lng, true);
                    });
                } else {
                    marker.setLatLng([lat, lng]);
                }
            }

            function reverseLookup(lat, lng) {
                setStatus(@json(__('Finding location name…')), true);
                fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&accept-language=en&lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lng), {
                    headers: { 'Accept': 'application/json' },
                })
                    .then(function (res) {
                        if (!res.ok) throw new Error('Reverse lookup failed');
                        return res.json();
                    })
                    .then(function (data) {
                        if (data && data.display_name) {
                            writeAddressField(data.display_name);
                            setStatus(@json(__('Location selected from map. Drag pin or edit text anytime.')), true);
                        } else {
                            setStatus(@json(__('Map pin placed. You can edit the location field above.')), true);
                        }
                    })
                    .catch(function () {
                        setStatus(@json(__('Map pin placed. Please enter or verify the location name above.')), true);
                    });
            }

            function applyPin(lat, lng, shouldReverse, knownLabel) {
                lat = parseFloat(parseFloat(lat).toFixed(7));
                lng = parseFloat(parseFloat(lng).toFixed(7));
                ensureMarker(lat, lng);
                map.setView([lat, lng], Math.max(map.getZoom(), 15), { animate: true });
                if (latField) latField.value = lat.toFixed(7);
                if (lngField) lngField.value = lng.toFixed(7);

                if (knownLabel) {
                    writeAddressField(knownLabel);
                    setStatus(@json(__('Location selected from map. Drag pin or edit text anytime.')), true);
                } else if (shouldReverse) {
                    reverseLookup(lat, lng);
                } else {
                    setStatus(@json(__('Location pinned on map.')), true);
                }
            }

            function clearPin() {
                if (marker) {
                    map.removeLayer(marker);
                    marker = null;
                }
                if (latField) latField.value = '';
                if (lngField) lngField.value = '';
                setStatus(@json(__('Click anywhere on the map or search above to fill the location automatically.')), false);
            }

            function searchPlaces(query, autoPickFirst, preserveAddrField) {
                query = (query || '').trim();
                if (query.length < 2) {
                    if (resultsEl) resultsEl.classList.add('hidden');
                    return;
                }

                if (resultsEl && !autoPickFirst) {
                    resultsEl.innerHTML = '<div class="px-3.5 py-2.5 text-xs text-slate-500">' + @json(__('Searching places…')) + '</div>';
                    resultsEl.classList.remove('hidden');
                }

                var fetchNominatim = fetch('https://nominatim.openstreetmap.org/search?format=jsonv2&accept-language=en&limit=6&q=' + encodeURIComponent(query), {
                    headers: { 'Accept': 'application/json' },
                })
                    .then(function (r) {
                        if (!r.ok) throw new Error('Nominatim unavailable');
                        return r.json();
                    })
                    .then(function (items) {
                        return (items || []).map(function (it) {
                            return {
                                lat: parseFloat(it.lat),
                                lng: parseFloat(it.lon),
                                label: it.display_name,
                            };
                        });
                    });

                var fetchPhoton = function () {
                    return fetch('https://photon.komoot.io/api/?limit=6&q=' + encodeURIComponent(query))
                        .then(function (r) {
                            if (!r.ok) throw new Error('Photon unavailable');
                            return r.json();
                        })
                        .then(function (geo) {
                            return ((geo && geo.features) || []).map(function (f) {
                                var p = f.properties || {};
                                var coords = (f.geometry && f.geometry.coordinates) || [0, 0];
                                var parts = [p.name, p.street, p.district, p.city || p.county, p.state, p.country].filter(Boolean);
                                return {
                                    lat: parseFloat(coords[1]),
                                    lng: parseFloat(coords[0]),
                                    label: parts.join(', '),
                                };
                            });
                        });
                };

                fetchNominatim
                    .then(function (results) {
                        if (results.length > 0) return results;
                        return fetchPhoton();
                    })
                    .catch(function () {
                        return fetchPhoton();
                    })
                    .then(function (results) {
                        results = (results || []).filter(function (item) {
                            return !isNaN(item.lat) && !isNaN(item.lng) && item.label;
                        });

                        if (autoPickFirst && results.length > 0) {
                            applyPin(results[0].lat, results[0].lng, false, preserveAddrField ? null : results[0].label);
                            if (resultsEl) resultsEl.classList.add('hidden');
                            return;
                        }
                        if (autoPickFirst && results.length === 0) {
                            setStatus(@json(__('Could not locate typed text automatically. Click directly on the map instead.')), false);
                            return;
                        }

                        if (!resultsEl) return;
                        resultsEl.innerHTML = '';

                        if (results.length === 0) {
                            var emptyDiv = document.createElement('div');
                            emptyDiv.className = 'px-3.5 py-2.5 text-xs text-slate-500';
                            emptyDiv.textContent = @json(__('No matching places found. Try clicking directly on the map.'));
                            resultsEl.appendChild(emptyDiv);
                            resultsEl.classList.remove('hidden');
                            return;
                        }

                        results.forEach(function (item) {
                            var btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'w-full text-left px-3.5 py-2.5 hover:bg-slate-50 text-xs text-slate-700 flex items-start gap-2 transition';

                            var icon = document.createElement('i');
                            icon.className = 'fa-solid fa-location-dot text-blue-600 mt-0.5 flex-shrink-0';
                            var span = document.createElement('span');
                            span.textContent = item.label;

                            btn.appendChild(icon);
                            btn.appendChild(span);
                            btn.addEventListener('click', function () {
                                applyPin(item.lat, item.lng, false, item.label);
                                if (searchEl) searchEl.value = item.label;
                                resultsEl.classList.add('hidden');
                            });
                            resultsEl.appendChild(btn);
                        });
                        resultsEl.classList.remove('hidden');
                    })
                    .catch(function () {
                        if (resultsEl) {
                            resultsEl.innerHTML = '';
                            var errDiv = document.createElement('div');
                            errDiv.className = 'px-3.5 py-2.5 text-xs text-amber-700 bg-amber-50';
                            errDiv.textContent = @json(__('Place search unavailable right now. Click directly on the map to pin location.'));
                            resultsEl.appendChild(errDiv);
                            resultsEl.classList.remove('hidden');
                        }
                    });
            }

            if (hasInitialPin) {
                ensureMarker(parsedLat, parsedLng);
                setStatus(@json(__('Pinned location loaded. Click or drag pin to update.')), true);
            } else {
                setStatus(@json(__('Click anywhere on the map or search above to fill the location automatically.')), false);
            }

            map.on('click', function (e) {
                applyPin(e.latlng.lat, e.latlng.lng, true);
                if (resultsEl) resultsEl.classList.add('hidden');
            });

            var debounceTimer = null;
            if (searchEl) {
                searchEl.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    var val = searchEl.value.trim();
                    if (val.length < 3) {
                        if (resultsEl) resultsEl.classList.add('hidden');
                        return;
                    }
                    debounceTimer = setTimeout(function () { searchPlaces(val, false); }, 450);
                });

                searchEl.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        clearTimeout(debounceTimer);
                        searchPlaces(searchEl.value, false);
                    }
                });
            }

            if (searchBtn) {
                searchBtn.addEventListener('click', function () {
                    if (searchEl) searchPlaces(searchEl.value, false);
                });
            }

            if (findAddrBtn && addrField) {
                findAddrBtn.addEventListener('click', function () {
                    var text = addrField.value.trim();
                    if (text.length < 2) {
                        addrField.focus();
                        setStatus(@json(__('Type a location name first, then click Find Typed Location.')), hasInitialPin);
                        return;
                    }
                    setStatus(@json(__('Locating typed address on map…')), false);
                    searchPlaces(text, true, true);
                });
            }

            if (locateBtn) {
                locateBtn.addEventListener('click', function () {
                    if (!navigator.geolocation) {
                        setStatus(@json(__('Browser location is not supported on this device.')), false);
                        return;
                    }
                    setStatus(@json(__('Detecting current location…')), false);
                    navigator.geolocation.getCurrentPosition(
                        function (pos) {
                            applyPin(pos.coords.latitude, pos.coords.longitude, true);
                        },
                        function () {
                            setStatus(@json(__('Unable to detect current location. Click on the map instead.')), false);
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                });
            }

            if (clearBtn) {
                clearBtn.addEventListener('click', clearPin);
            }

            document.addEventListener('click', function (e) {
                if (resultsEl && !resultsEl.contains(e.target) && e.target !== searchEl && e.target !== searchBtn) {
                    resultsEl.classList.add('hidden');
                }
            });

            setTimeout(function () { map.invalidateSize(); }, 250);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                waitForLeaflet({{ $initFn }});
            });
        } else {
            waitForLeaflet({{ $initFn }});
        }
    })();
    </script>
    @endpush
@endif
