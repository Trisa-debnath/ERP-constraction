@extends('admin.layouts.master')

@section('title', __('Record Meter Reading'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Meter Readings'), 'url' => route('admin.equipment.meter-readings.index')]]" current="{{ __('Record Meter Reading') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Record Meter Reading') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Select equipment to auto-fill its current site, store, mileage, and hour meter. Site and store are locked to the equipment\'s current assignment.') }}</p>
        </div>

        <form action="{{ route('admin.equipment.meter-readings.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <div class="grid grid-cols-12 gap-6">
                    <x-form.select2 name="equipment_id" inputId="meter_reading_equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="old('equipment_id', $equipment?->id)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="reading_at" type="datetime-local" label="{{ __('Reading Time') }}" :value="old('reading_at', now()->format('Y-m-d\\TH:i'))" req="true" col="col-span-12 md:col-span-6" />

                    <x-form.input name="site_display" inputId="meter_reading_site_display" label="{{ __('Current Site') }}" :value="old('site_display', $equipment?->assignedSite?->site_name)" readonly col="col-span-12 md:col-span-6" />
                    <x-form.input name="store_display" inputId="meter_reading_store_display" label="{{ __('Current Store') }}" :value="old('store_display', $equipment?->assignedStore?->store_name)" readonly col="col-span-12 md:col-span-6" />

                    <x-form.input name="mileage_reading" inputId="meter_reading_mileage" type="number" step="0.01" min="0" label="{{ __('Mileage Reading') }}" :value="old('mileage_reading', $equipment?->current_mileage)" col="col-span-12 md:col-span-6" />
                    <x-form.input name="hour_meter_reading" inputId="meter_reading_hour_meter" type="number" step="0.01" min="0" label="{{ __('Hour Meter Reading') }}" :value="old('hour_meter_reading', $equipment?->current_hour_meter)" col="col-span-12 md:col-span-6" />

                    <x-form.input name="location_snapshot" inputId="meter_reading_location" label="{{ __('Location Snapshot') }}" :value="old('location_snapshot', $equipment?->current_location)" col="col-span-12" />
                    <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks')" col="col-span-12" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.equipment.meter-readings.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
                <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">{{ __('Save Reading') }}</button>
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
                const $siteDisplay = $('#meter_reading_site_display');
                const $storeDisplay = $('#meter_reading_store_display');
                const $mileage = $('#meter_reading_mileage');
                const $hourMeter = $('#meter_reading_hour_meter');
                const $location = $('#meter_reading_location');

                if (!meta) {
                    $siteDisplay.val('');
                    $storeDisplay.val('');
                    return;
                }

                $siteDisplay.val(meta.site_name || '');
                $storeDisplay.val(meta.store_name || '');
                $mileage.val(meta.mileage ?? '');
                $hourMeter.val(meta.hour_meter ?? '');
                $location.val(meta.location || '');
            }

            $(document).ready(function() {
                $('#meter_reading_equipment_id').on('change', function() {
                    applyEquipmentMeta($(this).val());
                });
            });
        })();
    </script>
@endpush
