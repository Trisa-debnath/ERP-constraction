@extends('admin.layouts.master')

@section('title', __('Update Equipment Status'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Status Updates'), 'url' => route('admin.equipment.status-history.index')]]" current="{{ __('Update Equipment Status') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Update Equipment Status') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Select equipment to auto-fill its current site, store, mileage, and hour meter. Site and store are locked to the equipment\'s current assignment.') }}</p>
        </div>

        <form action="{{ route('admin.equipment.status-history.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <div class="grid grid-cols-12 gap-6">
                    <x-form.select2 name="equipment_id" inputId="status_history_equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="old('equipment_id', $equipment?->id)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="changed_at" type="datetime-local" label="{{ __('Changed At') }}" :value="old('changed_at', now()->format('Y-m-d\\TH:i'))" req="true" col="col-span-12 md:col-span-6" />

                    <x-form.input name="site_display" inputId="status_history_site_display" label="{{ __('Current Site') }}" :value="old('site_display', $equipment?->assignedSite?->site_name)" readonly col="col-span-12 md:col-span-6" />
                    <x-form.input name="store_display" inputId="status_history_store_display" label="{{ __('Current Store') }}" :value="old('store_display', $equipment?->assignedStore?->store_name)" readonly col="col-span-12 md:col-span-6" />

                    <x-form.select2 name="to_status" inputId="status_history_to_status" label="{{ __('New Status') }}" :options="$equipmentStatuses" :selected="old('to_status', $equipment?->working_status?->value ?? $equipment?->working_status)" req="true" col="col-span-12 md:col-span-4" />
                    <x-form.select2 name="condition_status" inputId="status_history_condition_status" label="{{ __('Condition') }}" :options="$conditionStatuses" :selected="old('condition_status', $equipment?->condition_status?->value ?? $equipment?->condition_status)" col="col-span-12 md:col-span-4" />
                    <x-form.input name="current_location" inputId="status_history_location" label="{{ __('Location Snapshot') }}" :value="old('current_location', $equipment?->current_location)" col="col-span-12 md:col-span-4" />

                    <div class="col-span-12 md:col-span-4">
                        <input type="hidden" name="close_active_assignment" value="0">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Assignment') }}</label>
                        <label class="h-11 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] inline-flex items-center gap-3 text-[#0F1B2D]">
                            <input type="checkbox" name="close_active_assignment" value="1" class="accent-blue-600" {{ old('close_active_assignment') ? 'checked' : '' }}>
                            {{ __('Close active assignment') }}
                        </label>
                    </div>
                    <x-form.input name="mileage_snapshot" inputId="status_history_mileage" type="number" step="0.01" min="0" label="{{ __('Mileage Snapshot') }}" :value="old('mileage_snapshot', $equipment?->current_mileage)" col="col-span-12 md:col-span-4" />
                    <x-form.input name="hour_meter_snapshot" inputId="status_history_hour_meter" type="number" step="0.01" min="0" label="{{ __('Hour Meter Snapshot') }}" :value="old('hour_meter_snapshot', $equipment?->current_hour_meter)" col="col-span-12 md:col-span-4" />

                    <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks')" col="col-span-12" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.equipment.status-history.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
                <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">{{ __('Update Status') }}</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const equipmentMeta = @json($equipmentMeta);

            function applyEquipmentMeta(equipmentId) {
                const meta = equipmentMeta[equipmentId];
                const $siteDisplay = $('#status_history_site_display');
                const $storeDisplay = $('#status_history_store_display');
                const $location = $('#status_history_location');
                const $mileage = $('#status_history_mileage');
                const $hourMeter = $('#status_history_hour_meter');
                const $toStatus = $('#status_history_to_status');
                const $condition = $('#status_history_condition_status');

                if (!meta) {
                    $siteDisplay.val('');
                    $storeDisplay.val('');
                    return;
                }

                $siteDisplay.val(meta.site_name || '');
                $storeDisplay.val(meta.store_name || '');
                $location.val(meta.location || '');
                $mileage.val(meta.mileage ?? '');
                $hourMeter.val(meta.hour_meter ?? '');

                if (meta.working_status) {
                    $toStatus.val(meta.working_status).trigger('change.select2');
                }

                if (meta.condition_status) {
                    $condition.val(meta.condition_status).trigger('change.select2');
                }
            }

            $(document).ready(function() {
                $('#status_history_equipment_id').on('change', function() {
                    applyEquipmentMeta($(this).val());
                });
            });
        })();
    </script>
@endpush
