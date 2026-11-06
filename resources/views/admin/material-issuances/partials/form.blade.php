@php
    $formItems = collect($prefillItems)->values()->all();
@endphp

<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
    <div class="grid grid-cols-12 gap-6">
        <x-form.select2 name="site_id" :label="__('Site')" :options="$sites" :selected="old('site_id', $issueRequest->site_id)" req="true" />
        <x-form.select2 name="store_id" :label="__('Store')" :options="$stores" :selected="old('store_id', $issueRequest->store_id)" req="true" />
        <x-form.select2 name="requested_for_employee_id" :label="__('Receiver Employee')" :options="collect(['' => __('Select employee')])->merge($employees)->toArray()" :selected="old('requested_for_employee_id', $issueRequest->requested_for_employee_id)" />
        <x-form.input name="receiver_name" :label="__('Receiver Name')" :value="old('receiver_name', $issueRequest->receiver_name)" />
        <x-form.input name="issue_date" :label="__('Planned Issue Date')" type="date" :value="old('issue_date', optional($issueRequest->issue_date)->toDateString())" />
        <x-form.textarea name="purpose_of_use" :label="__('Purpose of Use')" :value="old('purpose_of_use', $issueRequest->purpose_of_use)" col="col-span-12" req="true" />
        <x-form.textarea name="remarks" :label="__('Remarks')" :value="old('remarks', $issueRequest->remarks)" col="col-span-12" />
    </div>
</div>

<div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-4">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Requested Materials') }}</h2>
            <p class="text-sm text-[#8D9BAD] mt-1">{{ __('List every material only once. Requested quantities are approved and confirmed in later stages.') }}</p>
        </div>
        <button type="button" data-add-issue-row class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 font-medium text-xs inline-flex items-center gap-1.5">
            {{ __('Add Row') }}
        </button>
    </div>

    <div class="space-y-4" data-issue-items data-next-index="{{ count($formItems) }}">
        @foreach ($formItems as $index => $item)
            <div class="grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4" data-issue-item>
                <div class="col-span-12 md:col-span-5">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Material') }}</label>
                    <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                        name="items[{{ $index }}][material_id]">
                        <option value="">{{ __('Select Material') }}</option>
                        @foreach ($materials as $materialId => $materialLabel)
                            <option value="{{ $materialId }}" @selected(($item['material_id'] ?? null) == $materialId)>{{ $materialLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Requested Quantity') }}</label>
                    <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                        name="items[{{ $index }}][quantity_requested]" value="{{ $item['quantity_requested'] ?? '' }}">
                </div>
                <div class="col-span-12 md:col-span-3">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Line Notes') }}</label>
                    <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                        name="items[{{ $index }}][remarks]" value="{{ $item['remarks'] ?? '' }}">
                </div>
                <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                    <button type="button" data-remove-issue-row class="h-11 px-3 rounded-full border border-[#FECACA] text-[#B91C1C]">
                        {{ __('Remove') }}
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <template id="material-issue-item-template">
        <div class="grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4" data-issue-item>
            <div class="col-span-12 md:col-span-5">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Material') }}</label>
                <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                    data-name="material_id">
                    <option value="">{{ __('Select Material') }}</option>
                    @foreach ($materials as $materialId => $materialLabel)
                        <option value="{{ $materialId }}">{{ $materialLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-12 md:col-span-3">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Requested Quantity') }}</label>
                <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                    data-name="quantity_requested">
            </div>
            <div class="col-span-12 md:col-span-3">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Line Notes') }}</label>
                <input type="text" class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                    data-name="remarks">
            </div>
            <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                <button type="button" data-remove-issue-row class="h-11 px-3 rounded-full border border-[#FECACA] text-[#B91C1C]">
                    {{ __('Remove') }}
                </button>
            </div>
        </div>
    </template>

    <x-input-error :messages="$errors->get('items')" class="mt-2" />
</div>

<div class="flex items-center justify-end gap-3">
    <a href="{{ route('admin.material-issuances.index') }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
        {{ __('Cancel') }}
    </a>
    <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
        {{ $issueRequest->exists ? __('Update Draft') : __('Save Draft') }}
    </button>
</div>

@push('scripts')
    <script>
        (function() {
            const siteSelector = '#site_id';
            const storeSelector = '#store_id';
            const lookupUrl = @json(route('admin.lookups.site-stores'));
            const selectedStoreId = @json((string) old('store_id', $issueRequest->store_id));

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
            const container = document.querySelector('[data-issue-items]');
            const addButton = document.querySelector('[data-add-issue-row]');
            const template = document.getElementById('material-issue-item-template');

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
                const row = fragment.querySelector('[data-issue-item]');
                const nextIndex = Number(container.dataset.nextIndex || 0);

                assignNames(row, nextIndex);
                container.dataset.nextIndex = String(nextIndex + 1);
                container.appendChild(fragment);
            });

            container.addEventListener('click', function(event) {
                const removeButton = event.target.closest('[data-remove-issue-row]');

                if (!removeButton) {
                    return;
                }

                removeButton.closest('[data-issue-item]')?.remove();
            });
        })();
    </script>
@endpush
