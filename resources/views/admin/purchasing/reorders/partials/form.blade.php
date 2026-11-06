@php
    $formItems = collect($prefillItems)->values()->all();
@endphp

<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
    <div class="grid grid-cols-12 gap-6">
        <x-form.select2 name="site_id" :label="__('Site')" :options="$sites" :selected="$selectedSiteId" req="true" />
        <x-form.select2 name="store_id" :label="__('Store')" :options="$stores" :selected="$selectedStoreId" req="true" />
        <x-form.select2 name="supplier_id" :label="__('Supplier')" :options="$suppliers" :selected="old('supplier_id', $purchaseRequest->supplier_id)" />
        <x-form.input name="required_date" :label="__('Required Date')" type="date" :value="old('required_date', optional($purchaseRequest->required_date)->toDateString())" />
        <x-form.textarea name="remarks" :label="__('Request Notes')" :value="old('remarks', $purchaseRequest->remarks)" col="col-span-12" />
    </div>
</div>

<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-4">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Reorder Items') }}</h2>
            <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Current stock and reorder levels will be snapshotted automatically when the draft is saved.') }}</p>
        </div>
        <button type="button" data-add-reorder-row
            class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 font-medium text-xs inline-flex items-center gap-1.5">
            {{ __('Add Row') }}
        </button>
    </div>

    <div class="space-y-4" data-reorder-items data-next-index="{{ count($formItems) }}">
        @foreach ($formItems as $index => $item)
            <div class="grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4" data-reorder-item>
                <div class="col-span-12 md:col-span-4">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Material') }}</label>
                    <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                        name="items[{{ $index }}][material_id]">
                        <option value="">{{ __('Select Material') }}</option>
                        @foreach ($materials as $materialId => $materialLabel)
                            <option value="{{ $materialId }}" @selected(($item['material_id'] ?? null) == $materialId)>{{ $materialLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-12 md:col-span-2">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Qty Needed') }}</label>
                    <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                        name="items[{{ $index }}][requested_quantity]" value="{{ $item['requested_quantity'] ?? '' }}">
                </div>
                <div class="col-span-12 md:col-span-2">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Est. Unit Cost') }}</label>
                    <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                        name="items[{{ $index }}][estimated_unit_cost]" value="{{ $item['estimated_unit_cost'] ?? '' }}">
                </div>
                <div class="col-span-12 md:col-span-3">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Preferred Supplier') }}</label>
                    <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                        name="items[{{ $index }}][supplier_id]">
                        <option value="">{{ __('Select Supplier') }}</option>
                        @foreach ($suppliers as $supplierId => $supplierLabel)
                            <option value="{{ $supplierId }}" @selected(($item['supplier_id'] ?? null) == $supplierId)>{{ $supplierLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                    <button type="button" data-remove-reorder-row class="h-11 px-3 rounded-full border border-[#FECACA] text-[#B91C1C]">
                        {{ __('Remove') }}
                    </button>
                </div>
                <div class="col-span-12">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Item Notes') }}</label>
                    <textarea rows="2" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                        name="items[{{ $index }}][remarks]">{{ $item['remarks'] ?? '' }}</textarea>
                </div>
            </div>
        @endforeach
    </div>

    <template id="purchase-reorder-item-template">
        <div class="grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4" data-reorder-item>
            <div class="col-span-12 md:col-span-4">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Material') }}</label>
                <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                    data-name="material_id">
                    <option value="">{{ __('Select Material') }}</option>
                    @foreach ($materials as $materialId => $materialLabel)
                        <option value="{{ $materialId }}">{{ $materialLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-12 md:col-span-2">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Qty Needed') }}</label>
                <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                    data-name="requested_quantity">
            </div>
            <div class="col-span-12 md:col-span-2">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Est. Unit Cost') }}</label>
                <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                    data-name="estimated_unit_cost">
            </div>
            <div class="col-span-12 md:col-span-3">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Preferred Supplier') }}</label>
                <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                    data-name="supplier_id">
                    <option value="">{{ __('Select Supplier') }}</option>
                    @foreach ($suppliers as $supplierId => $supplierLabel)
                        <option value="{{ $supplierId }}">{{ $supplierLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                <button type="button" data-remove-reorder-row class="h-11 px-3 rounded-full border border-[#FECACA] text-[#B91C1C]">
                    {{ __('Remove') }}
                </button>
            </div>
            <div class="col-span-12">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Item Notes') }}</label>
                <textarea rows="2" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                    data-name="remarks"></textarea>
            </div>
        </div>
    </template>

    <x-input-error :messages="$errors->get('items')" class="mt-2" />
</div>

@push('scripts')
    <script>
        (function() {
            const siteSelector = '#site_id';
            const storeSelector = '#store_id';
            const lookupUrl = @json(route('admin.lookups.site-stores'));
            const selectedStoreId = @json((string) $selectedStoreId);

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

        (function() {
            const container = document.querySelector('[data-reorder-items]');
            const addButton = document.querySelector('[data-add-reorder-row]');
            const template = document.getElementById('purchase-reorder-item-template');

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
                const row = fragment.querySelector('[data-reorder-item]');
                const nextIndex = Number(container.dataset.nextIndex || 0);

                assignNames(row, nextIndex);
                container.dataset.nextIndex = String(nextIndex + 1);
                container.appendChild(fragment);
            });

            container.addEventListener('click', function(event) {
                const removeButton = event.target.closest('[data-remove-reorder-row]');

                if (!removeButton) {
                    return;
                }

                removeButton.closest('[data-reorder-item]')?.remove();
            });
        })();
    </script>
@endpush
