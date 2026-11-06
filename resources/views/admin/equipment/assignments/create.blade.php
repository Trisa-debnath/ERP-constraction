@extends('admin.layouts.master')

@section('title', __('Create Site Assignment'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Site Assignments'), 'url' => route('admin.equipment.assignments.index')]]" current="{{ __('Create Site Assignment') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        {{-- @include('admin.equipment.partials.navigation') --}}

        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Site Assignment') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Select equipment to auto-fill its current site, keep that site locked, and choose the related store for this assignment.') }}</p>
        </div>

        <form action="{{ route('admin.equipment.assets.assignments.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <div class="grid grid-cols-12 gap-6">
                    <input type="hidden" name="site_id" id="assignment_site_id" value="{{ old('site_id', $equipment?->assigned_site_id) }}">

                    <x-form.select2 name="equipment_id" inputId="assignment_equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="old('equipment_id', $equipment?->id)" req="true" col="col-span-12 md:col-span-6" />
                    <div class="col-span-12 md:col-span-6">
                        <x-form.input name="site_display" inputId="assignment_site_display" label="{{ __('Assigned Site') }}" :value="old('site_display', $equipment?->assignedSite?->site_name)" readonly col="col-span-12" />
                        <x-input-error :messages="$errors->get('site_id')" class="mt-1" />
                    </div>
                    <x-form.select2 name="store_id" inputId="assignment_store_id" label="{{ __('Assigned Store') }}" :options="[]" :selected="old('store_id', $equipment?->assigned_store_id)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="assigned_from" type="datetime-local" label="{{ __('Assigned From') }}" :value="old('assigned_from', now()->format('Y-m-d\\TH:i'))" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="received_by" label="{{ __('Received By') }}" :options="$users" :selected="old('received_by')" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="condition_on_assignment" label="{{ __('Condition on Assignment') }}" :options="$conditionStatuses" :selected="old('condition_on_assignment', $equipment?->condition_status?->value ?? $equipment?->condition_status)" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="working_status" label="{{ __('Working Status') }}" :options="$equipmentStatuses" :selected="old('working_status', \App\Enums\EquipmentStatus::AssignedToSite->value)" col="col-span-12 md:col-span-6" />
                    <x-form.input name="start_mileage" type="number" step="0.01" min="0" label="{{ __('Start Mileage') }}" :value="old('start_mileage', $equipment?->current_mileage)" col="col-span-12 md:col-span-6" />
                    <x-form.input name="start_hour_meter" type="number" step="0.01" min="0" label="{{ __('Hour Meter Reading') }}" :value="old('start_hour_meter', $equipment?->current_hour_meter)" col="col-span-12 md:col-span-6" />
                    <x-form.input name="current_location" label="{{ __('Current Location') }}" :value="old('current_location', $equipment?->current_location)" col="col-span-12 md:col-span-6" />
                    <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks')" col="col-span-12" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.equipment.assignments.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
                <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">{{ __('Create Site Assignment') }}</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const equipmentMeta = @json($equipmentMeta);
            const lookupUrl = @json(route('admin.lookups.site-stores'));
            const initialStoreId = @json((string) old('store_id', $equipment?->assigned_store_id));

            function resetStoreOptions($store, placeholder) {
                $store.empty().append(new Option('', '', false, false));
                $store.data('placeholder', placeholder);
            }

            function rebuildStoreOptions(stores, selectedValue = '') {
                const $store = $('#assignment_store_id');
                const placeholder = stores.length ? '{{ __('Select a store') }}' : '{{ __('No stores available') }}';

                resetStoreOptions($store, placeholder);

                stores.forEach(function(store) {
                    const option = new Option(store.text, store.id, false, String(store.id) === String(selectedValue));
                    $store.append(option);
                });

                $store.trigger('change.select2');
            }

            function loadStores(siteId, selectedValue = '') {
                const $store = $('#assignment_store_id');

                if (!siteId) {
                    resetStoreOptions($store, '{{ __('Select equipment with a current site first') }}');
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

            function applyEquipmentMeta(equipmentId, preferredStoreId = '') {
                const meta = equipmentMeta[equipmentId];
                const siteId = meta?.site_id || '';
                const siteName = meta?.site_name || '';
                const storeId = preferredStoreId || meta?.store_id || '';

                $('#assignment_site_id').val(siteId);
                $('#assignment_site_display').val(siteName);

                loadStores(siteId, storeId);
            }

            $(document).ready(function() {
                $('#assignment_equipment_id').on('change', function() {
                    applyEquipmentMeta($(this).val());
                });

                applyEquipmentMeta($('#assignment_equipment_id').val(), initialStoreId);
            });
        })();
    </script>
@endpush
