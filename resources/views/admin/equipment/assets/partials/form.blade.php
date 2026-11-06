<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    @php
        $isEdit = ($method ?? 'POST') !== 'POST';
    @endphp

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="equipment_code" label="{{ __('Equipment Code') }}" :value="$equipment->equipment_code" req="true" />
            <x-form.input name="equipment_name" label="{{ __('Equipment Name') }}" :value="$equipment->equipment_name" req="true" />
            <x-form.input name="equipment_type" label="{{ __('Equipment Type') }}" :value="$equipment->equipment_type" />
            <x-form.select2 name="category_id" label="{{ __('Category') }}" :options="$categories" :selected="$equipment->category_id" />
            <x-form.input name="brand" label="{{ __('Brand') }}" :value="$equipment->brand" />
            <x-form.input name="model" label="{{ __('Model') }}" :value="$equipment->model" />
            <x-form.input name="serial_number" label="{{ __('Serial Number') }}" :value="$equipment->serial_number" />
            <x-form.input name="registration_number" label="{{ __('Registration') }}" :value="$equipment->registration_number" />
            <x-form.select2 name="ownership_type" label="{{ __('Ownership') }}" :options="$ownershipTypes" :selected="$equipment->ownership_type?->value ?? $equipment->ownership_type" req="true" />
            <x-form.input name="owner_name" label="{{ __('Owner / Provider') }}" :value="$equipment->owner_name" />
            @if ($isEdit)
                <input type="hidden" name="assigned_site_id" value="{{ old('assigned_site_id', $equipment->assigned_site_id) }}">
                <input type="hidden" name="assigned_store_id" value="{{ old('assigned_store_id', $equipment->assigned_store_id) }}">

                <div class="col-span-12 md:col-span-6">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Current Site') }}</label>
                    <div class="min-h-[50px] rounded-[14px] border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[15px] text-[#0D1828]">
                        {{ $equipment->assignedSite?->site_name ?? __('Unassigned') }}
                    </div>
                    <p class="mt-2 text-xs text-[#64748B]">{{ __('Not changed from this form. Use movement or assignment actions to update site/store.') }}</p>
                </div>

                <div class="col-span-12 md:col-span-6">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Current Store') }}</label>
                    <div class="min-h-[50px] rounded-[14px] border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[15px] text-[#0D1828]">
                        {{ $equipment->assignedStore?->store_name ?? __('Unassigned') }}
                    </div>
                    <p class="mt-2 text-xs text-[#64748B]">{{ __('No direct change here so movement history stays accurate.') }}</p>
                </div>
            @else
                <x-form.select2 name="assigned_site_id" label="{{ __('Current Site') }}" :options="$sites->pluck('site_name', 'id')->all()" :selected="old('assigned_site_id', $equipment->assigned_site_id)" req="true" />
                <x-form.select2 name="assigned_store_id" label="{{ __('Current Store') }}" :options="$stores" :selected="old('assigned_store_id', $equipment->assigned_store_id)" req="true" />
            @endif
            <x-form.input name="current_location" label="{{ __('Current Location') }}" :value="$equipment->current_location" />
            @if ($isEdit)
                <input type="hidden" name="working_status" value="{{ $equipment->working_status?->value ?? $equipment->working_status }}">

                <div class="col-span-12 md:col-span-6">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Working Status') }}</label>
                    <div class="min-h-[50px] rounded-[14px] border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[15px] text-[#0D1828]">
                        {{ $equipmentStatuses[$equipment->working_status?->value ?? $equipment->working_status] ?? str($equipment->working_status?->value ?? $equipment->working_status)->replace('_', ' ')->title() }}
                    </div>
                    <p class="mt-2 text-xs text-[#64748B]">{{ __('Not changed from this form. Use status history, dispatch/arrival, or maintenance actions to update working status.') }}</p>
                </div>
            @else
                <x-form.select2 name="working_status" label="{{ __('Working Status') }}" :options="$equipmentStatuses" :selected="$equipment->working_status?->value ?? $equipment->working_status" req="true" />
            @endif
            <x-form.select2 name="condition_status" label="{{ __('Condition') }}" :options="$conditionStatuses" :selected="$equipment->condition_status?->value ?? $equipment->condition_status" req="true" />
            <x-form.select2 name="meter_type" label="{{ __('Meter Type') }}" :options="$meterTypes" :selected="$equipment->meter_type?->value ?? $equipment->meter_type" req="true" />
            {{-- <x-form.input name="current_mileage" label="{{ __('Current Mileage') }}" :value="$equipment->current_mileage" type="number" step="0.01" min="0" />
            <x-form.input name="current_hour_meter" label="{{ __('Current Hour Meter') }}" :value="$equipment->current_hour_meter" type="number" step="0.01" min="0" /> --}}
            <x-form.input name="purchase_cost" label="{{ __('Purchase Cost') }}" :value="$equipment->purchase_cost" type="number" step="0.01" min="0" />
            <x-form.select2 name="status" label="{{ __('Record Status') }}" :options="$recordStatuses" :selected="$equipment->status?->value ?? $equipment->status" req="true" />
            <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="$equipment->remarks" col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.equipment.assets.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>

@if (! $isEdit)
    @push('scripts')
        <script>
            (function() {
                const siteSelector = '#assigned_site_id';
                const storeSelector = '#assigned_store_id';
                const lookupUrl = @json(route('admin.lookups.site-stores'));
                const selectedStoreId = @json((string) old('assigned_store_id', $equipment->assigned_store_id));

                function resetStoreOptions($store, placeholder) {
                    $store.empty().append(new Option('', '', false, false));
                    $store.data('placeholder', placeholder);
                }

                function rebuildStoreOptions(stores, selectedValue = '') {
                    const $store = $(storeSelector);
                    const placeholder = stores.length ? '{{ __('Select a store') }}' : '{{ __('No stores available') }}';

                    resetStoreOptions($store, placeholder);

                    stores.forEach(function(store) {
                        const option = new Option(store.text, store.id, false, String(store.id) === String(selectedValue));
                        $store.append(option);
                    });

                    $store.trigger('change.select2');
                }

                function loadStores(siteId, selectedValue = '') {
                    const $store = $(storeSelector);

                    if (!siteId) {
                        resetStoreOptions($store, '{{ __('Select a site first') }}');
                        $store.val('').trigger('change.select2');
                        return;
                    }

                    $store.prop('disabled', true);
                    resetStoreOptions($store, '{{ __('Loading stores...') }}');
                    $store.trigger('change.select2');

                    $.getJSON(lookupUrl, {
                            site_id: siteId
                        })
                        .done(function(response) {
                            rebuildStoreOptions(response.data || [], selectedValue);
                        })
                        .fail(function() {
                            resetStoreOptions($store, '{{ __('Unable to load stores') }}');
                            $store.val('').trigger('change.select2');
                        })
                        .always(function() {
                            $store.prop('disabled', false);
                        });
                }

                $(document).ready(function() {
                    const initialSiteId = $(siteSelector).val();

                    if (!initialSiteId) {
                        resetStoreOptions($(storeSelector), '{{ __('Select a site first') }}');
                        $(storeSelector).trigger('change.select2');
                    }

                    $(siteSelector).on('change', function() {
                        loadStores($(this).val());
                    });

                    if (initialSiteId) {
                        loadStores(initialSiteId, selectedStoreId);
                    }
                });
            })();
        </script>
    @endpush
@endif
