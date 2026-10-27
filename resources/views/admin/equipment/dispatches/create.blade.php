@extends('admin.layouts.master')

@section('title', __('Create Transfer Request'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Dispatch Records'), 'url' => route('admin.equipment.movements.index', ['record_view' => 'dispatch'])]]" current="{{ __('Create Transfer Request') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        {{-- @include('admin.equipment.partials.navigation', ['recordView' => 'dispatch']) --}}

        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Transfer Request') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Create a transfer request first. The equipment will stay at the source site until the request is approved and then dispatched.') }}</p>
        </div>

        <form action="{{ route('admin.equipment.dispatches.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <input type="hidden" name="workflow_id" value="{{ old('workflow_id', $defaultWorkflowId) }}">

            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <div class="grid grid-cols-12 gap-6">
                    <x-form.select2 name="equipment_id" label="{{ __('Equipment Name') }}" :options="$equipmentOptions" :selected="old('equipment_id', $equipment?->id)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="source_site_id" label="{{ __('Source Site') }}" :options="$sites" :selected="old('source_site_id', $equipment?->assigned_site_id)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="source_store_id" label="{{ __('Source Store') }}" :options="$stores" :selected="old('source_store_id', $equipment?->assigned_store_id)" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="destination_site_id" label="{{ __('Destination Site') }}" :options="$destinationSites" :selected="old('destination_site_id')" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="destination_store_id" label="{{ __('Destination Store') }}" :options="$stores" :selected="old('destination_store_id')" col="col-span-12 md:col-span-6" />
                    <x-form.input name="dispatch_date" type="date" label="{{ __('Dispatch Date') }}" :value="old('dispatch_date', now()->toDateString())" req="true" col="col-span-12 md:col-span-3" />
                    <x-form.input name="dispatch_time" type="time" label="{{ __('Dispatch Time') }}" :value="old('dispatch_time', now()->format('H:i'))" req="true" col="col-span-12 md:col-span-3" />
                    <x-form.input name="mileage_reading" type="number" step="0.01" min="0" label="{{ __('Mileage Reading') }}" :value="old('mileage_reading', $equipment?->current_mileage)" col="col-span-12 md:col-span-3" />
                    <x-form.input name="hour_meter_reading" type="number" step="0.01" min="0" label="{{ __('Hour Meter Reading') }}" :value="old('hour_meter_reading', $equipment?->current_hour_meter)" col="col-span-12 md:col-span-3" />
                    <x-form.select2 name="machine_condition" label="{{ __('Machine Condition on Dispatch') }}" :options="$conditionStatuses" :selected="old('machine_condition', $equipment?->condition_status?->value ?? $equipment?->condition_status)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="working_status" label="{{ __('Working Status Snapshot') }}" :options="$equipmentStatuses" :selected="old('working_status', $equipment?->working_status?->value ?? $equipment?->working_status)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="dispatched_by" label="{{ __('Dispatched By') }}" :options="$users" :selected="old('dispatched_by', auth()->id())" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="approved_by" label="{{ __('Approved By') }}" :options="$users" :selected="old('approved_by')" col="col-span-12 md:col-span-6" />
                    <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks')" col="col-span-12" />
                    <x-form.select2 name="image_category_id" label="{{ __('Image Category') }}" :options="$imageCategoryOptions" :selected="old('image_category_id')" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="image_folder_id" label="{{ __('Image Folder') }}" :options="$imageFolderOptions" :selected="old('image_folder_id', $defaultImageFolderId)" col="col-span-12 md:col-span-6" />
                    <div class="col-span-12">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Supporting Images') }}</label>
                        <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-[14px] border border-[#E2E6EA] bg-white px-4 py-3 text-[15px] text-[#0D1828]">
                        <x-input-error :messages="$errors->get('images')" class="mt-1" />
                        <x-input-error :messages="$errors->get('images.*')" class="mt-1" />
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.equipment.movements.index', ['record_view' => 'dispatch']) }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
                <button type="submit" class="h-11 px-6 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Create Transfer Request') }}</button>
            </div>
        </form>
    </div>
@endsection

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
                    $store.append(new Option(store.text, store.id, false, String(store.id) === String(selectedValue)));
                });

                $store.trigger('change.select2');
            }

            function loadStores(siteId, storeSelector, selectedValue = '') {
                const $store = $(storeSelector);

                if (!siteId) {
                    resetStoreOptions($store, '{{ __('Select a site first') }}');
                    $store.val('').trigger('change.select2');
                    return;
                }

                $store.prop('disabled', true);
                resetStoreOptions($store, '{{ __('Loading stores...') }}');
                $store.trigger('change.select2');

                $.getJSON(lookupUrl, { site_id: siteId })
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

            function configureSiteStoreLookup(siteSelector, storeSelector, selectedStoreId) {
                const $site = $(siteSelector);
                const $store = $(storeSelector);
                const initialSiteId = $site.val();

                if (!initialSiteId) {
                    resetStoreOptions($store, '{{ __('Select a site first') }}');
                    $store.trigger('change.select2');
                }

                $site.on('change', function() {
                    loadStores($(this).val(), storeSelector);
                });

                if (initialSiteId) {
                    loadStores(initialSiteId, storeSelector, selectedStoreId);
                }
            }

            $(document).ready(function() {
                configureSiteStoreLookup(
                    '#source_site_id',
                    '#source_store_id',
                    @json((string) old('source_store_id', $equipment?->assigned_store_id))
                );

                configureSiteStoreLookup(
                    '#destination_site_id',
                    '#destination_store_id',
                    @json((string) old('destination_store_id'))
                );
            });
        })();
    </script>
@endpush
