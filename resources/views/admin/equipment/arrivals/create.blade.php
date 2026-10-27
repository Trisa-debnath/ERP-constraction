@extends('admin.layouts.master')

@section('title', __('Create Arrival Record'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Arrival Records'), 'url' => route('admin.equipment.movements.index', ['record_view' => 'arrival'])]]" current="{{ __('Create Arrival Record') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        {{-- @include('admin.equipment.partials.navigation', ['recordView' => 'arrival']) --}}

        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Arrival Record') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Record an equipment arrival against a dispatched or in-transit transfer for the selected equipment and site.') }}</p>
        </div>

        <form action="{{ route('admin.equipment.arrivals.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <div class="grid grid-cols-12 gap-6">
                    <x-form.select2 name="equipment_id" label="{{ __('Equipment Name') }}" :options="$equipmentOptions" :selected="old('equipment_id', $selectedEquipment?->id)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="site_id" label="{{ __('Site Name') }}" :options="$sites" :selected="old('site_id', $selectedMovement?->destination_site_id)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="destination_store_id" label="{{ __('Arrival Store') }}" :options="$stores" :selected="old('destination_store_id', $selectedMovement?->destination_store_id)" col="col-span-12 md:col-span-6" />
                    <x-form.input name="arrival_date" type="date" label="{{ __('Arrival Date') }}" :value="old('arrival_date', now()->toDateString())" req="true" col="col-span-12 md:col-span-3" />
                    <x-form.input name="arrival_time" type="time" label="{{ __('Arrival Time') }}" :value="old('arrival_time', now()->format('H:i'))" req="true" col="col-span-12 md:col-span-3" />
                    <x-form.input name="receipt_mileage_reading" type="number" step="0.01" min="0" label="{{ __('Mileage Reading') }}" :value="old('receipt_mileage_reading', $selectedMovement?->mileage_reading)" col="col-span-12 md:col-span-3" />
                    <x-form.input name="receipt_hour_meter_reading" type="number" step="0.01" min="0" label="{{ __('Hour Meter Reading') }}" :value="old('receipt_hour_meter_reading', $selectedMovement?->hour_meter_reading)" col="col-span-12 md:col-span-3" />
                    <x-form.select2 name="receipt_condition" label="{{ __('Machine Condition on Arrival') }}" :options="$conditionStatuses" :selected="old('receipt_condition', $selectedMovement?->equipment?->condition_status?->value ?? $selectedMovement?->equipment?->condition_status)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="receipt_working_status" label="{{ __('Working Status') }}" :options="$equipmentStatuses" :selected="old('receipt_working_status', \App\Enums\EquipmentStatus::AssignedToSite->value)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="receipt_location" label="{{ __('Arrival Location') }}" :value="old('receipt_location', $selectedMovement?->equipment?->current_location)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="received_by" label="{{ __('Received By') }}" :options="$users" :selected="old('received_by', auth()->id())" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="approved_by" label="{{ __('Approved By') }}" :options="$users" :selected="old('approved_by', $selectedMovement?->approved_by)" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="image_category_id" label="{{ __('Image Category') }}" :options="$imageCategoryOptions" :selected="old('image_category_id')" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="image_folder_id" label="{{ __('Image Folder') }}" :options="$imageFolderOptions" :selected="old('image_folder_id', $defaultImageFolderId)" col="col-span-12 md:col-span-6" />
                    <div class="col-span-12">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Supporting Images') }}</label>
                        <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-[14px] border border-[#E2E6EA] bg-white px-4 py-3 text-[15px] text-[#0D1828]">
                        <x-input-error :messages="$errors->get('images')" class="mt-1" />
                        <x-input-error :messages="$errors->get('images.*')" class="mt-1" />
                    </div>
                    <x-form.textarea name="discrepancy_notes" label="{{ __('Remarks') }}" :value="old('discrepancy_notes')" col="col-span-12" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.equipment.movements.index', ['record_view' => 'arrival']) }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
                <button type="submit" class="h-11 px-6 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Create Arrival Record') }}</button>
            </div>
        </form>
    </div>
@endsection
