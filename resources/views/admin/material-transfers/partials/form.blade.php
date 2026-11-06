@php
    $formItems = collect($prefillItems)->values()->all();
@endphp

<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
    <div class="grid grid-cols-12 gap-6">
        <x-form.select2 name="source_site_id" :label="__('Source Site')" :options="$sites" :selected="old('source_site_id', $transfer->source_site_id)" req="true" />
        <x-form.select2 name="source_store_id" :label="__('Source Store')" :options="$stores" :selected="old('source_store_id', $transfer->source_store_id)" req="true" />
        <x-form.select2 name="destination_site_id" :label="__('Destination Site')" :options="$destinationSites" :selected="old('destination_site_id', $transfer->destination_site_id)" req="true" />
        <x-form.select2 name="destination_store_id" :label="__('Destination Store')" :options="$stores" :selected="old('destination_store_id', $transfer->destination_store_id)" req="true" />
        <x-form.input name="transfer_date" :label="__('Planned Transfer Date')" type="date" :value="old('transfer_date', optional($transfer->transfer_date)->toDateString())" />
        <x-form.textarea name="remarks" :label="__('Remarks')" :value="old('remarks', $transfer->remarks)" col="col-span-12" />
    </div>
</div>

<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-4">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Transfer Items') }}</h2>
            <p class="text-sm text-[#8D9BAD] mt-1">{{ __('List each material once. Requested quantities will be approved, dispatched, and received in later stages.') }}</p>
        </div>
        <button type="button" data-add-transfer-row class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 font-medium text-xs inline-flex items-center gap-1.5">
            {{ __('Add Row') }}
        </button>
    </div>

    <div class="space-y-4" data-transfer-items data-next-index="{{ count($formItems) }}">
        @foreach ($formItems as $index => $item)
            <div class="grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4" data-transfer-item>
                <div class="col-span-12 md:col-span-5">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Material') }}</label>
                    <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none" name="items[{{ $index }}][material_id]">
                        <option value="">{{ __('Select Material') }}</option>
                        @foreach ($materials as $materialId => $materialLabel)
                            <option value="{{ $materialId }}" @selected(($item['material_id'] ?? null) == $materialId)>{{ $materialLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Requested Quantity') }}</label>
                    <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none" name="items[{{ $index }}][quantity_requested]" value="{{ $item['quantity_requested'] ?? '' }}">
                </div>
                <div class="col-span-12 md:col-span-3">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Line Notes') }}</label>
                    <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none" name="items[{{ $index }}][remarks]" value="{{ $item['remarks'] ?? '' }}">
                </div>
                <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                    <button type="button" data-remove-transfer-row class="h-11 px-3 rounded-full border border-[#FECACA] text-[#B91C1C]">
                        {{ __('Remove') }}
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <template id="material-transfer-item-template">
        <div class="grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4" data-transfer-item>
            <div class="col-span-12 md:col-span-5">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Material') }}</label>
                <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none" data-name="material_id">
                    <option value="">{{ __('Select Material') }}</option>
                    @foreach ($materials as $materialId => $materialLabel)
                        <option value="{{ $materialId }}">{{ $materialLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-12 md:col-span-3">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Requested Quantity') }}</label>
                <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none" data-name="quantity_requested">
            </div>
            <div class="col-span-12 md:col-span-3">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Line Notes') }}</label>
                <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none" data-name="remarks">
            </div>
            <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                <button type="button" data-remove-transfer-row class="h-11 px-3 rounded-full border border-[#FECACA] text-[#B91C1C]">
                    {{ __('Remove') }}
                </button>
            </div>
        </div>
    </template>

    <x-input-error :messages="$errors->get('items')" class="mt-2" />
</div>

<div class="flex items-center justify-end gap-3">
    <a href="{{ route('admin.material-transfers.index') }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
        {{ __('Cancel') }}
    </a>
    <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
        {{ $transfer->exists ? __('Update Draft') : __('Save Draft') }}
    </button>
</div>

@push('scripts')
    <script>
        (function() {
            const lookupUrl = @json(route('admin.lookups.site-stores'));

            function resetStoreOptions($store, placeholder) {
                $store.empty().append(new Option('', '', false, false));
                $store.data('placeholder', placeholder);
            }

            function rebuildStoreOptions(storeSelector, stores, selectedValue = '') {
                const $store = $(storeSelector);
                const placeholder = stores.length ? '{{ __('Select a store') }}' : '{{ __('No stores available') }}';

                resetStoreOptions($store, placeholder);

                stores.forEach(function(store) {
                    const option = new Option(store.text, store.id, false, String(store.id) === String(selectedValue));
                    $store.append(option);
                });

                $store.trigger('change.select2');
            }

            function loadStores(siteId, storeSelector, selectedValue = '', extraParams = {}) {
                const $store = $(storeSelector);

                if (!siteId) {
                    resetStoreOptions($store, '{{ __('Select a site first') }}');
                    $store.val('').trigger('change.select2');
                    return;
                }

                $store.prop('disabled', true);
                resetStoreOptions($store, '{{ __('Loading stores...') }}');
                $store.trigger('change.select2');

                $.getJSON(lookupUrl, Object.assign({
                        site_id: siteId
                    }, extraParams))
                    .done(function(response) {
                        rebuildStoreOptions(storeSelector, response.data || [], selectedValue);
                    })
                    .fail(function() {
                        resetStoreOptions($store, '{{ __('Unable to load stores') }}');
                        $store.val('').trigger('change.select2');
                    })
                    .always(function() {
                        $store.prop('disabled', false);
                    });
            }

            function configureSiteStoreLookup(siteSelector, storeSelector, selectedStoreId, extraParams = {}) {
                const $site = $(siteSelector);
                const $store = $(storeSelector);
                const initialSiteId = $site.val();

                if (!initialSiteId) {
                    resetStoreOptions($store, '{{ __('Select a site first') }}');
                    $store.trigger('change.select2');
                }

                $site.on('change', function() {
                    loadStores($(this).val(), storeSelector, '', extraParams);
                });

                if (initialSiteId) {
                    loadStores(initialSiteId, storeSelector, selectedStoreId, extraParams);
                }
            }

            function excludeSourceFromDestination() {
                const $source = $('#source_site_id');
                const $destination = $('#destination_site_id');
                const sourceSiteId = $source.val();

                $destination.find('option').each(function() {
                    const $option = $(this);

                    if ($option.val() === '') {
                        return;
                    }

                    $option.prop('disabled', sourceSiteId !== '' && $option.val() === sourceSiteId);
                });

                if (sourceSiteId !== '' && $destination.val() === sourceSiteId) {
                    $destination.val('').trigger('change.select2');
                    loadStores('', '#destination_store_id');
                }

                $destination.trigger('change.select2');
            }

            $(document).ready(function() {
                configureSiteStoreLookup(
                    '#source_site_id',
                    '#source_store_id',
                    @json((string) old('source_store_id', $transfer->source_store_id))
                );

                configureSiteStoreLookup(
                    '#destination_site_id',
                    '#destination_store_id',
                    @json((string) old('destination_store_id', $transfer->destination_store_id)),
                    { ignore_access: 1 }
                );

                $('#source_site_id').on('change', excludeSourceFromDestination);
                excludeSourceFromDestination();
            });

            const container = document.querySelector('[data-transfer-items]');
            const addButton = document.querySelector('[data-add-transfer-row]');
            const template = document.getElementById('material-transfer-item-template');

            if (!container || !addButton || !template) {
                return;
            }

            const assignNames = function(row, index) {
                row.querySelectorAll('[data-name]').forEach(function(field) {
                    field.name = `items[${index}][${field.dataset.name}]`;
                });
            };

            addButton.addEventListener('click', function() {
                const fragment = template.content.cloneNode(true);
                const row = fragment.querySelector('[data-transfer-item]');
                const nextIndex = Number(container.dataset.nextIndex || 0);

                assignNames(row, nextIndex);
                container.dataset.nextIndex = String(nextIndex + 1);
                container.appendChild(fragment);
            });

            container.addEventListener('click', function(event) {
                const removeButton = event.target.closest('[data-remove-transfer-row]');

                if (!removeButton) {
                    return;
                }

                removeButton.closest('[data-transfer-item]')?.remove();
            });
        })();
    </script>
@endpush
