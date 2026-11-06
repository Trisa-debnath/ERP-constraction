@extends('admin.layouts.master')

@section('title', __('Record Opening Balance'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Record Opening Balance') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Record Opening Balance') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Seed a store balance through the immutable ledger without editing stock directly.') }}</p>
        </div>

        @can('admin.inventory.stocks.opening-balance.store')
            <form action="{{ route('admin.inventory.stocks.opening-balance.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <div class="grid grid-cols-12 gap-6">
                        <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites" :selected="old('site_id', request('site_id'))" req="true" />
                        <x-form.select2 name="store_id" label="{{ __('Store') }}" :options="$stores" :selected="old('store_id', request('store_id'))" req="true" />
                        <x-form.select2 name="material_id" label="{{ __('Material') }}" :options="$materials" :selected="request('material_id')" req="true" />
                        <x-form.select2 name="supplier_id" label="{{ __('Supplier') }}" :options="$suppliers" :selected="old('supplier_id')" req="true" />
                        <x-form.select2 name="employee_id" label="{{ __('Employee') }}" :options="$employees" :selected="old('employee_id')" req="true" />
                        <x-form.input name="quantity" label="{{ __('Opening Quantity') }}" :value="old('quantity')" req="true" />
                        <x-form.input name="unit_cost" label="{{ __('Unit Cost') }}" :value="old('unit_cost')" />
                        <x-form.input name="reorder_level" label="{{ __('Reorder Level Override') }}" :value="old('reorder_level')" />
                        <x-form.input name="maximum_stock_level" label="{{ __('Maximum Stock Level Override') }}" :value="old('maximum_stock_level')" />
                        <x-form.input name="reason" label="{{ __('Reason') }}" :value="old('reason', __('Opening balance'))" />
                        <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks')" col="col-span-12" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.inventory.stocks.index') }}"
                        class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit"
                        class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
                        {{ __('Post Opening Balance') }}
                    </button>
                </div>
            </form>
        @endcan
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const siteSelector = '#site_id';
            const storeSelector = '#store_id';
            const lookupUrl = @json(route('admin.lookups.site-stores'));
            const selectedStoreId = @json((string) old('store_id', request('store_id', '')));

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
