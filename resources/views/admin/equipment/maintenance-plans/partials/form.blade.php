@php
    $selectedEquipmentId = old('equipment_id', $equipment?->id ?? $maintenancePlan->equipment_id);
    $selectedSiteId = old('site_id', $maintenancePlan->site_id ?? $equipment?->assigned_site_id);
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.select2 name="equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="$selectedEquipmentId" req="true" col="col-span-12 md:col-span-6" />
            <x-form.select2 name="site_id" label="{{ __('Site Context') }}" :options="$sites" :selected="$selectedSiteId" col="col-span-12 md:col-span-6" />
            <x-form.input name="plan_name" label="{{ __('Plan Name') }}" :value="old('plan_name', $maintenancePlan->plan_name)" req="true" col="col-span-12 md:col-span-6" />
            <x-form.input name="maintenance_type" label="{{ __('Maintenance Type') }}" :value="old('maintenance_type', $maintenancePlan->maintenance_type)" req="true" col="col-span-12 md:col-span-6" />
            <x-form.select2 name="trigger_type" label="{{ __('Trigger Type') }}" :options="$triggerTypes" :selected="old('trigger_type', $maintenancePlan->trigger_type?->value ?? $maintenancePlan->trigger_type)" req="true" col="col-span-12 md:col-span-6" />
            <x-form.select2 name="is_active" label="{{ __('Status') }}" :options="$statusOptions" :selected="old('is_active', $maintenancePlan->is_active ? '1' : '0')" req="true" col="col-span-12 md:col-span-6" />
            <x-form.input name="interval_days" type="number" min="1" label="{{ __('Interval Days') }}" :value="old('interval_days', $maintenancePlan->interval_days)" col="col-span-12 md:col-span-4" />
            <x-form.input name="interval_mileage" type="number" step="0.01" min="0" label="{{ __('Interval Mileage') }}" :value="old('interval_mileage', $maintenancePlan->interval_mileage)" col="col-span-12 md:col-span-4" />
            <x-form.input name="interval_hours" type="number" step="0.01" min="0" label="{{ __('Interval Hours') }}" :value="old('interval_hours', $maintenancePlan->interval_hours)" col="col-span-12 md:col-span-4" />
            <x-form.input name="lead_days" type="number" min="0" label="{{ __('Reminder Lead Days') }}" :value="old('lead_days', $maintenancePlan->lead_days)" col="col-span-12 md:col-span-4" />
            <x-form.input name="lead_mileage" type="number" step="0.01" min="0" label="{{ __('Reminder Lead Mileage') }}" :value="old('lead_mileage', $maintenancePlan->lead_mileage)" col="col-span-12 md:col-span-4" />
            <x-form.input name="lead_hours" type="number" step="0.01" min="0" label="{{ __('Reminder Lead Hours') }}" :value="old('lead_hours', $maintenancePlan->lead_hours)" col="col-span-12 md:col-span-4" />
            <x-form.input name="last_service_date" type="date" label="{{ __('Last Service Date') }}" :value="old('last_service_date', optional($maintenancePlan->last_service_date)->toDateString())" col="col-span-12 md:col-span-4" />
            <x-form.input name="last_service_mileage" type="number" step="0.01" min="0" label="{{ __('Last Service Mileage') }}" :value="old('last_service_mileage', $maintenancePlan->last_service_mileage)" col="col-span-12 md:col-span-4" />
            <x-form.input name="last_service_hour_meter" type="number" step="0.01" min="0" label="{{ __('Last Service Hour Meter') }}" :value="old('last_service_hour_meter', $maintenancePlan->last_service_hour_meter)" col="col-span-12 md:col-span-4" />
            <x-form.textarea name="description" label="{{ __('Description') }}" :value="old('description', $maintenancePlan->description)" col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.equipment.maintenance-plans.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
        <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-xs inline-flex items-center text-sm">{{ $submitLabel }}</button>
    </div>
</form>
