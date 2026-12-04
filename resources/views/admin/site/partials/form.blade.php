@php
    $accessUserIds = old('access_user_ids', isset($site) ? $site->siteAccesses->pluck('user_id')->all() : []);
    $storeManagerOptions = $users->pluck('name', 'id')->toArray();
    $stores = old(
        'stores',
        isset($site)
            ? $site->stores->map(fn ($store) => [
                'id' => $store->id,
                'store_code' => $store->store_code,
                'store_name' => $store->store_name,
                'location_description' => $store->location_description,
                'manager_user_id' => $store->manager_user_id,
                'status' => $store->status?->value ?? $store->status,
            ])->toArray()
            : [['store_code' => '', 'store_name' => '', 'location_description' => '', 'manager_user_id' => '', 'status' => 'active']],
    );
    $storeStatusOptions = $storeStatuses;
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6" data-site-store-form>
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="mb-6 flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Site Information') }}</h3>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Set the site identity, timeline, budget, and site location for field teams.') }}</p>
            </div>
            <div class="inline-flex items-center rounded-full bg-[#FFF7E8] px-3 py-2 text-xs font-semibold uppercase tracking-[0.08em] text-[#B45309]">
                {{ __('Phase 3 · Sites') }}
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <x-form.select2 name="project_id" label="{{ __('Project') }}" :options="$projects->pluck('project_name', 'id')->toArray()"
                :selected="$site->project_id ?? null" req="true" col="col-span-12 md:col-span-6" />
            <x-form.input name="site_code" label="{{ __('Site Code') }}" :value="$site->site_code ?? null" req="true"
                col="col-span-12 md:col-span-6" />
            <x-form.input name="site_name" label="{{ __('Site Name') }}" :value="$site->site_name ?? null" req="true"
                col="col-span-12 md:col-span-6" />
            <x-form.select2 name="assigned_site_manager_user_id" label="{{ __('Site Manager') }}" :options="$users->pluck('name', 'id')->toArray()"
                :selected="$site->assigned_site_manager_user_id ?? null" col="col-span-12 md:col-span-6" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$site->status?->value ?? ($site->status ?? 'planning')" req="true"
                col="col-span-12 md:col-span-6" />
            <div class="col-span-12 md:col-span-6 space-y-3">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
                    {{ __('Active') }}
                </label>
                <label class="flex items-center justify-between gap-4 rounded-2xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 cursor-pointer">
                    <div>
                        <p class="text-sm font-semibold text-[#0F172A]">{{ __('Enable this site for operations') }}</p>
                        <p class="text-xs text-[#64748B]">{{ __('Turn this off to keep the site visible but unavailable for daily work.') }}</p>
                    </div>
                    <div class="relative inline-flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="peer sr-only"
                            {{ old('is_active', $site->is_active ?? true) ? 'checked' : '' }}>
                        <span class="h-7 w-12 rounded-full bg-[#CBD5E1] transition peer-checked:bg-blue-600 after:absolute after:left-[2px] after:top-[2px] after:h-6 after:w-6 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:after:translate-x-5"></span>
                    </div>
                </label>
                <x-input-error :messages="$errors->get('is_active')" class="mt-1" />
            </div>
            <x-form.date-picker name="start_date" label="{{ __('Start Date') }}" :value="$site->start_date?->format('Y-m-d') ?? null"
                col="col-span-12 md:col-span-4" />
            <x-form.date-picker name="expected_end_date" label="{{ __('Expected End Date') }}" :value="$site->expected_end_date?->format('Y-m-d') ?? null"
                col="col-span-12 md:col-span-4" />
            <x-form.date-picker name="actual_end_date" label="{{ __('Actual End Date') }}" :value="$site->actual_end_date?->format('Y-m-d') ?? null"
                col="col-span-12 md:col-span-4" />
            <x-form.input name="estimated_budget" type="number" step="0.01" label="{{ __('Estimated Budget') }}" :value="$site->estimated_budget ?? null"
                col="col-span-12 md:col-span-4" />
            <x-form.textarea name="site_description" label="{{ __('Description') }}" :value="$site->site_description ?? null"
                rows="3" col="col-span-12 md:col-span-8" />
            <x-form.textarea name="status_remarks" label="{{ __('Status Change Remarks') }}" :value="null"
                rows="3" col="col-span-12" />
        </div>

        @php
            $hasPinnedCoords = filled(old('latitude', $site->latitude ?? null)) && filled(old('longitude', $site->longitude ?? null));
        @endphp
        <div class="mt-4 rounded-2xl border border-[#E2E6EA] bg-[#FAFBFC] p-5">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h4 class="text-base font-bold text-[#0F1B2D]">{{ __('Location') }}</h4>
                    <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Type a normal site location or search and click on the map below to set it without any API key.') }}</p>
                </div>
                <span id="site-location-pin-badge"
                    class="{{ $hasPinnedCoords ? 'inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 border border-emerald-200' : 'inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-medium text-[#475467] border border-[#E2E8F0]' }}">
                    {{ $hasPinnedCoords ? __('Pinned on map') : __('Optional map pin') }}
                </span>
            </div>

            <input type="hidden" name="latitude" id="site-latitude-field" value="{{ old('latitude', $site->latitude ?? '') }}">
            <input type="hidden" name="longitude" id="site-longitude-field" value="{{ old('longitude', $site->longitude ?? '') }}">

            <div class="mt-4 grid grid-cols-12 gap-5">
                <x-form.textarea
                    name="site_address"
                    textAreaId="site-address-field"
                    label="{{ __('Location') }}"
                    :value="$site->site_address ?? null"
                    placeholder="{{ __('e.g., Sector 11, Uttara, Dhaka — type manually or pick from map') }}"
                    req="true"
                    rows="2"
                    col="col-span-12"
                />

                <div class="col-span-12">
                    <x-google.map-picker
                        map-id="site-location-map"
                        lat-field-id="site-latitude-field"
                        lng-field-id="site-longitude-field"
                        addr-field-id="site-address-field"
                        status-badge-id="site-location-pin-badge"
                        :default-lat="$site->latitude ?? 23.8103"
                        :default-lng="$site->longitude ?? 90.4125"
                        height="360px"
                    />
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <h3 class="text-lg font-bold text-[#0F1B2D] mb-4">{{ __('User Site Access') }}</h3>
        <x-form.select2 name="access_user_ids[]" label="{{ __('Accessible Users') }}" :options="$users->pluck('name', 'id')->toArray()"
            :selected="$accessUserIds" col="col-span-12" inputId="site_access_users" placeholder="{{ __('Select users') }}" multiple />
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Site Stores') }}</h3>
            <button type="button" class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium text-xs inline-flex items-center gap-1.5" data-add-store-row>
                {{ __('Add Store') }}
            </button>
        </div>

        <div class="space-y-4" data-store-rows data-next-index="{{ count($stores) }}">
            @foreach ($stores as $index => $store)
                <div class="rounded-2xl border border-[#E2E6EA] p-4" data-store-row>
                    <input type="hidden" name="stores[{{ $index }}][id]" value="{{ $store['id'] ?? '' }}">
                    <div class="mb-4 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#0F172A]">{{ __('Store') }} {{ $loop->iteration }}</p>
                            <p class="text-xs text-[#64748B]">{{ __('Capture the operational store code, owner, and readiness.') }}</p>
                        </div>
                        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#FECACA] text-[#DC2626] transition hover:bg-[#FEF2F2]" data-remove-store-row title="{{ __('Remove store') }}">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-12 md:col-span-3">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Store Code') }} <span class="text-red-500 not-italic">*</span></label>
                            <input type="text" required class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[{{ $index }}][store_code]" value="{{ $store['store_code'] ?? '' }}">
                        </div>
                        <div class="col-span-12 md:col-span-3">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Store Name') }} <span class="text-red-500 not-italic">*</span></label>
                            <input type="text" required class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[{{ $index }}][store_name]" value="{{ $store['store_name'] ?? '' }}">
                        </div>
                        <div class="col-span-12 md:col-span-3">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Location') }}</label>
                            <input type="text" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[{{ $index }}][location_description]" value="{{ $store['location_description'] ?? '' }}">
                        </div>
                        <div class="col-span-12 md:col-span-3">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Store Manager') }}</label>
                            <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[{{ $index }}][manager_user_id]">
                                <option value="">{{ __('Select manager') }}</option>
                                @foreach ($storeManagerOptions as $userId => $userName)
                                    <option value="{{ $userId }}" @selected((string) ($store['manager_user_id'] ?? '') === (string) $userId)>{{ $userName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-12 md:col-span-3">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Status') }}</label>
                            <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[{{ $index }}][status]">
                                @foreach ($storeStatusOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(($store['status'] ?? 'active') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.sites.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>

@push('scripts')
    <script>
        (function() {
            function createStoreOptions(options, selectedValue, placeholder) {
                return [`<option value="">${placeholder}</option>`]
                    .concat(Object.entries(options).map(([value, label]) => {
                        const selected = String(selectedValue || '') === String(value) ? ' selected' : '';
                        return `<option value="${value}"${selected}>${label}</option>`;
                    }))
                    .join('');
            }

            function initSiteStoreForm() {
                document.querySelectorAll('[data-site-store-form]').forEach(function(form) {
                    if (form.dataset.siteStoreReady === '1') {
                        return;
                    }

                    form.dataset.siteStoreReady = '1';

                    const addButton = form.querySelector('[data-add-store-row]');
                    const rowsContainer = form.querySelector('[data-store-rows]');
                    const managerOptions = @json($storeManagerOptions);
                    const statusOptions = @json($storeStatusOptions);

                    if (!addButton || !rowsContainer) {
                        return;
                    }

                    function nextIndex() {
                        const current = Number(rowsContainer.dataset.nextIndex || rowsContainer.children.length || 0);
                        rowsContainer.dataset.nextIndex = String(current + 1);
                        return current;
                    }

                    function bindRemoveButton(button) {
                        button.addEventListener('click', function() {
                            if (rowsContainer.querySelectorAll('[data-store-row]').length <= 1) {
                                window.alert(@json(__('At least one store is required.')));
                                return;
                            }

                            const row = button.closest('[data-store-row]');
                            row?.remove();
                        });
                    }

                    rowsContainer.querySelectorAll('[data-remove-store-row]').forEach(bindRemoveButton);

                    addButton.addEventListener('click', function() {
                        const index = nextIndex();
                        const row = document.createElement('div');
                        row.className = 'rounded-2xl border border-[#E2E6EA] p-4';
                        row.setAttribute('data-store-row', '');
                        row.innerHTML = `
                            <input type="hidden" name="stores[${index}][id]" value="">
                            <div class="mb-4 flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-[#0F172A]">{{ __('Store') }}</p>
                                    <p class="text-xs text-[#64748B]">{{ __('Capture the operational store code, owner, and readiness.') }}</p>
                                </div>
                                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#FECACA] text-[#DC2626] transition hover:bg-[#FEF2F2]" data-remove-store-row title="{{ __('Remove store') }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Store Code') }} <span class="text-red-500 not-italic">*</span></label>
                                    <input type="text" required class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[${index}][store_code]" value="">
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Store Name') }} <span class="text-red-500 not-italic">*</span></label>
                                    <input type="text" required class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[${index}][store_name]" value="">
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Location') }}</label>
                                    <input type="text" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[${index}][location_description]" value="">
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Store Manager') }}</label>
                                    <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[${index}][manager_user_id]">
                                        ${createStoreOptions(managerOptions, '', @json(__('Select manager')))}
                                    </select>
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Status') }}</label>
                                    <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="stores[${index}][status]">
                                        ${createStoreOptions(statusOptions, 'active', '')}
                                    </select>
                                </div>
                            </div>
                        `;

                        rowsContainer.appendChild(row);
                        bindRemoveButton(row.querySelector('[data-remove-store-row]'));
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSiteStoreForm);
            } else {
                initSiteStoreForm();
            }
        })();
    </script>
@endpush
