@php
    $costItems = old('cost_items', isset($maintenanceRecord) && $maintenanceRecord->exists
        ? $maintenanceRecord->costItems->map(fn ($item) => [
            'cost_category' => $item->cost_category,
            'item_name' => $item->item_name,
            'quantity' => $item->quantity,
            'unit_cost' => $item->unit_cost,
            'total_cost' => $item->total_cost,
            'notes' => $item->notes,
        ])->all()
        : [[], []]);
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-6" data-maintenance-form>
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.select2 name="equipment_id" inputId="maintenance_equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="$equipment?->id ?? old('equipment_id', $maintenanceRecord->equipment_id)" req="true" col="col-span-12 md:col-span-6" />
            <x-form.select2 name="maintenance_plan_id" inputId="maintenance_plan_id" label="{{ __('Maintenance Plan') }}" :options="$plans" :selected="old('maintenance_plan_id', $maintenanceRecord->maintenance_plan_id)" col="col-span-12 md:col-span-6" />
            <input type="hidden" name="site_id" id="maintenance_site_id" value="{{ old('site_id', $maintenanceRecord->site_id ?? $equipment?->assigned_site_id) }}">
            <x-form.input name="site_display" inputId="maintenance_site_display" label="{{ __('Current Site') }}" :value="old('site_display', $maintenanceRecord->site?->site_name ?? $equipment?->assignedSite?->site_name)" readonly col="col-span-12 md:col-span-6" />
            <input type="hidden" name="store_id" id="maintenance_store_id" value="{{ old('store_id', $equipment?->assigned_store_id) }}">
            <x-form.input name="store_display" inputId="maintenance_store_display" label="{{ __('Current Store') }}" :value="old('store_display', $equipment?->assignedStore?->store_name)" readonly col="col-span-12 md:col-span-6" />
            <x-form.input name="maintenance_type" label="{{ __('Maintenance Type') }}" :value="old('maintenance_type', $maintenanceRecord->maintenance_type)" req="true" col="col-span-12 md:col-span-6" />
            <x-form.input name="service_date" type="date" label="{{ __('Service Date') }}" :value="old('service_date', optional($maintenanceRecord->service_date)->toDateString() ?? now()->toDateString())" req="true" col="col-span-12 md:col-span-6" />
            <x-form.input name="next_service_date" type="date" label="{{ __('Next Service Date') }}" :value="old('next_service_date', optional($maintenanceRecord->next_service_date)->toDateString())" col="col-span-12 md:col-span-6" />
            <x-form.select2 name="supplier_id" label="{{ __('Vendor / Supplier') }}" :options="$suppliers" :selected="old('supplier_id', $maintenanceRecord->supplier_id)" col="col-span-12 md:col-span-6" />
            <x-form.input name="technician_vendor_name" label="{{ __('Technician / Vendor Name') }}" :value="old('technician_vendor_name', $maintenanceRecord->technician_vendor_name)" col="col-span-12 md:col-span-6" />
            <x-form.input name="repair_status" label="{{ __('Repair Status') }}" :value="old('repair_status', $maintenanceRecord->repair_status)" col="col-span-12 md:col-span-6" />
            <x-form.input name="current_mileage" type="number" step="0.01" min="0" label="{{ __('Current Mileage') }}" :value="old('current_mileage', $maintenanceRecord->current_mileage ?? $equipment?->current_mileage)" col="col-span-12 md:col-span-4" />
            <x-form.input name="current_hour_meter" type="number" step="0.01" min="0" label="{{ __('Current Hour Meter') }}" :value="old('current_hour_meter', $maintenanceRecord->current_hour_meter ?? $equipment?->current_hour_meter)" col="col-span-12 md:col-span-4" />
            <x-form.input name="service_interval_days" type="number" min="1" label="{{ __('Interval Days') }}" :value="old('service_interval_days', $maintenanceRecord->service_interval_days)" col="col-span-12 md:col-span-4" />
            <x-form.input name="service_interval_mileage" type="number" step="0.01" min="0" label="{{ __('Interval Mileage') }}" :value="old('service_interval_mileage', $maintenanceRecord->service_interval_mileage)" col="col-span-12 md:col-span-4" />
            <x-form.input name="service_interval_hours" type="number" step="0.01" min="0" label="{{ __('Interval Hours') }}" :value="old('service_interval_hours', $maintenanceRecord->service_interval_hours)" col="col-span-12 md:col-span-4" />
            <x-form.input name="next_service_mileage" type="number" step="0.01" min="0" label="{{ __('Next Service Mileage') }}" :value="old('next_service_mileage', $maintenanceRecord->next_service_mileage)" col="col-span-12 md:col-span-4" />
            <x-form.input name="next_service_hour_meter" type="number" step="0.01" min="0" label="{{ __('Next Service Hour Meter') }}" :value="old('next_service_hour_meter', $maintenanceRecord->next_service_hour_meter)" col="col-span-12 md:col-span-4" />
            <x-form.textarea name="maintenance_description" label="{{ __('Maintenance Description') }}" :value="old('maintenance_description', $maintenanceRecord->maintenance_description)" req="true" col="col-span-12" />
            <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks', $maintenanceRecord->remarks)" col="col-span-12" />
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-start justify-between gap-4 flex-wrap mb-5">
            <div>
                <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Cost Items') }}</h3>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Capture labor, parts, outsourced work, and other maintenance costs as line items.') }}</p>
            </div>
            <button type="button" class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium text-xs inline-flex items-center gap-1.5" data-add-cost-row>
                {{ __('Add Cost Item') }}
            </button>
        </div>

        <div class="space-y-4" data-cost-rows data-next-index="{{ count($costItems) }}">
            @foreach ($costItems as $index => $item)
                <div class="grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4" data-cost-row>
                    <div class="col-span-12 flex justify-end">
                        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#FECACA] text-[#DC2626] transition hover:bg-[#FEF2F2]" data-remove-cost-row title="{{ __('Remove cost item') }}">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                    <x-form.input name="cost_items[{{ $index }}][cost_category]" label="{{ __('Category') }}" :value="data_get($item, 'cost_category')" col="col-span-12 md:col-span-3" />
                    <x-form.input name="cost_items[{{ $index }}][item_name]" label="{{ __('Item Name') }}" :value="data_get($item, 'item_name')" col="col-span-12 md:col-span-3" />
                    <x-form.input name="cost_items[{{ $index }}][quantity]" type="number" step="0.01" min="0" label="{{ __('Quantity') }}" :value="data_get($item, 'quantity', 1)" col="col-span-12 md:col-span-2" data-cost-quantity />
                    <x-form.input name="cost_items[{{ $index }}][unit_cost]" type="number" step="0.01" min="0" label="{{ __('Unit Cost') }}" :value="data_get($item, 'unit_cost', 0)" col="col-span-12 md:col-span-2" data-cost-unit />
                    <x-form.input name="cost_items[{{ $index }}][total_cost]" type="number" step="0.01" min="0" label="{{ __('Total Cost') }}" :value="data_get($item, 'total_cost', 0)" col="col-span-12 md:col-span-2" data-cost-total readonly />
                    <x-form.textarea name="cost_items[{{ $index }}][notes]" label="{{ __('Notes') }}" :value="data_get($item, 'notes')" col="col-span-12" />
                </div>
            @endforeach
        </div>

        <template data-cost-row-template>
            <div class="grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4" data-cost-row>
                <div class="col-span-12 flex justify-end">
                    <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#FECACA] text-[#DC2626] transition hover:bg-[#FEF2F2]" data-remove-cost-row title="{{ __('Remove cost item') }}">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
                <x-form.input name="cost_items[__INDEX__][cost_category]" label="{{ __('Category') }}" value="" col="col-span-12 md:col-span-3" />
                <x-form.input name="cost_items[__INDEX__][item_name]" label="{{ __('Item Name') }}" value="" col="col-span-12 md:col-span-3" />
                <x-form.input name="cost_items[__INDEX__][quantity]" type="number" step="0.01" min="0" label="{{ __('Quantity') }}" value="1" col="col-span-12 md:col-span-2" data-cost-quantity />
                <x-form.input name="cost_items[__INDEX__][unit_cost]" type="number" step="0.01" min="0" label="{{ __('Unit Cost') }}" value="0" col="col-span-12 md:col-span-2" data-cost-unit />
                <x-form.input name="cost_items[__INDEX__][total_cost]" type="number" step="0.01" min="0" label="{{ __('Total Cost') }}" value="0" col="col-span-12 md:col-span-2" data-cost-total readonly />
                <x-form.textarea name="cost_items[__INDEX__][notes]" label="{{ __('Notes') }}" value="" col="col-span-12" />
            </div>
        </template>
    </div>

    @if (! isset($maintenanceRecord) || ! $maintenanceRecord->exists)
        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="mb-5">
                <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Attachments') }}</h3>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Add maintenance files during record creation with their folders and categories.') }}</p>
            </div>

            <div class="grid grid-cols-12 gap-4">
                <div class="col-span-12">
                    <label for="attachment_files" class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">
                        {{ __('Attachment Files') }}
                    </label>
                    <input id="attachment_files" type="file" name="attachment_files[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                        class="@error('attachment_files') border-red-500 @elseif($errors->has('attachment_files.*')) border-red-500 @else border-[#E2E6EA] @enderror w-full rounded-[14px] border bg-white px-4 py-3 text-[15px] text-[#0D1828] file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:hover:bg-blue-700 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white focus:border-blue-500 focus:outline-none">
                    <x-input-error :messages="$errors->get('attachment_files')" class="mt-1" />
                    <x-input-error :messages="$errors->get('attachment_files.*')" class="mt-1" />
                </div>

                <x-form.select2 name="attachment_folder_id" label="{{ __('Folder') }}" :options="$attachmentFolders" :selected="old('attachment_folder_id', $defaultAttachmentFolderId)" :placeholder="__('Select folder')" col="col-span-12 md:col-span-6" />
                <x-form.select2 name="attachment_category_id" label="{{ __('Category') }}" :options="$attachmentCategories" :selected="old('attachment_category_id')" :placeholder="__('Select category')" col="col-span-12 md:col-span-6" />
                <x-form.textarea name="attachment_notes" label="{{ __('Attachment Notes') }}" :value="old('attachment_notes')" col="col-span-12" />
            </div>
        </div>
    @endif

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.equipment.maintenance.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
        <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-xs inline-flex items-center text-sm">{{ $submitLabel }}</button>
    </div>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-maintenance-form]').forEach(function (form) {
                const equipmentMeta = @json($equipmentMeta);
                const rowsContainer = form.querySelector('[data-cost-rows]');
                const addButton = form.querySelector('[data-add-cost-row]');
                const rowTemplate = form.querySelector('[data-cost-row-template]');
                const equipmentSelect = form.querySelector('#maintenance_equipment_id');
                const planSelect = form.querySelector('#maintenance_plan_id');
                const siteIdInput = form.querySelector('#maintenance_site_id');
                const siteDisplayInput = form.querySelector('#maintenance_site_display');
                const storeIdInput = form.querySelector('#maintenance_store_id');
                const storeDisplayInput = form.querySelector('#maintenance_store_display');
                const initialPlanId = @json((string) old('maintenance_plan_id', $maintenanceRecord->maintenance_plan_id));

                const bindCostRow = function (row) {
                    const quantity = row.querySelector('input[name*=\"[quantity]\"]');
                    const unitCost = row.querySelector('input[name*=\"[unit_cost]\"]');
                    const totalCost = row.querySelector('input[name*=\"[total_cost]\"]');
                    const removeButton = row.querySelector('[data-remove-cost-row]');

                    if (!quantity || !unitCost || !totalCost) {
                        return;
                    }

                    const recalculate = function () {
                        const quantityValue = parseFloat(quantity.value || 0);
                        const unitCostValue = parseFloat(unitCost.value || 0);
                        totalCost.value = (quantityValue * unitCostValue).toFixed(2);
                    };

                    quantity.addEventListener('input', recalculate);
                    unitCost.addEventListener('input', recalculate);

                    if (removeButton) {
                        removeButton.addEventListener('click', function () {
                            row.remove();
                        });
                    }

                    recalculate();
                };

                const syncPlanOptions = function (plans, selectedPlanId) {
                    if (!planSelect) {
                        return;
                    }

                    const selectValue = selectedPlanId ? String(selectedPlanId) : '';
                    planSelect.innerHTML = '';
                    planSelect.appendChild(new Option('', '', false, false));

                    plans.forEach(function (plan) {
                        const option = new Option(plan.text, plan.id, false, String(plan.id) === selectValue);
                        planSelect.appendChild(option);
                    });

                    planSelect.value = selectValue;
                    $(planSelect).trigger('change');
                };

                const applyEquipmentMeta = function (equipmentId, preferredPlanId = '') {
                    const meta = equipmentMeta[equipmentId];

                    if (!meta) {
                        if (siteIdInput) {
                            siteIdInput.value = '';
                        }

                        if (siteDisplayInput) {
                            siteDisplayInput.value = '';
                        }

                        if (storeIdInput) {
                            storeIdInput.value = '';
                        }

                        if (storeDisplayInput) {
                            storeDisplayInput.value = '';
                        }

                        syncPlanOptions([], '');
                        return;
                    }

                    if (siteIdInput) {
                        siteIdInput.value = meta.site_id ?? '';
                    }

                    if (siteDisplayInput) {
                        siteDisplayInput.value = meta.site_name || '';
                    }

                    if (storeIdInput) {
                        storeIdInput.value = meta.store_id ?? '';
                    }

                    if (storeDisplayInput) {
                        storeDisplayInput.value = meta.store_name || '';
                    }

                    const currentPlanValue = preferredPlanId || planSelect?.value || '';
                    const matchedPlan = (meta.plans || []).some(function (plan) {
                        return String(plan.id) === String(currentPlanValue);
                    });

                    syncPlanOptions(meta.plans || [], matchedPlan ? currentPlanValue : '');
                };

                form.querySelectorAll('[data-cost-row]').forEach(bindCostRow);

                if (equipmentSelect) {
                    applyEquipmentMeta(equipmentSelect.value, initialPlanId);

                    $(equipmentSelect).on('change', function () {
                        applyEquipmentMeta(this.value);
                    });
                }

                if (!rowsContainer || !addButton || !rowTemplate) {
                    return;
                }

                addButton.addEventListener('click', function () {
                    const nextIndex = Number(rowsContainer.dataset.nextIndex || 0);
                    const rowMarkup = rowTemplate.innerHTML.replaceAll('__INDEX__', String(nextIndex));
                    const wrapper = document.createElement('div');

                    wrapper.innerHTML = rowMarkup.trim();

                    const row = wrapper.firstElementChild;

                    if (!row) {
                        return;
                    }

                    rowsContainer.dataset.nextIndex = String(nextIndex + 1);
                    rowsContainer.appendChild(row);
                    bindCostRow(row);
                });
            });
        });
    </script>
@endpush
