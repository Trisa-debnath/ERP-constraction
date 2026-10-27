<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMeterType;
use App\Enums\EquipmentOwnershipType;
use App\Enums\EquipmentStatus;
use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use App\Models\SiteStore;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class EquipmentRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $equipmentId = $this->route('equipment')?->id;
        $isCreate = $equipmentId === null;

        return [
            'equipment_code' => ['required', 'string', 'max:80', Rule::unique('equipment', 'equipment_code')->ignore($equipmentId)],
            'equipment_name' => ['required', 'string', 'max:220'],
            'equipment_type' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:equipment_categories,id'],
            'brand' => ['nullable', 'string', 'max:120'],
            'model' => ['nullable', 'string', 'max:120'],
            'serial_number' => ['nullable', 'string', 'max:150'],
            'registration_number' => ['nullable', 'string', 'max:150'],
            'assigned_site_id' => [$isCreate ? 'required' : 'nullable', 'integer', 'exists:sites,id'],
            'assigned_store_id' => [$isCreate ? 'required' : 'nullable', 'integer', 'exists:site_stores,id', 'required_with:assigned_site_id'],
            'current_location' => ['nullable', 'string', 'max:255'],
            'ownership_type' => ['required', Rule::in(EquipmentOwnershipType::values())],
            'owner_name' => ['nullable', 'string', 'max:220'],
            'working_status' => [
                'required', Rule::in(array_keys(EquipmentStatus::options())),
            ],
            'condition_status' => ['required', Rule::in(EquipmentCondition::values())],
            'meter_type' => ['required', Rule::in(EquipmentMeterType::values())],
            'current_mileage' => ['nullable', 'numeric', 'min:0'],
            'current_hour_meter' => ['nullable', 'numeric', 'min:0'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $siteId = $this->input('assigned_site_id');
            $storeId = $this->input('assigned_store_id');
            $meterType = $this->input('meter_type');

            if ($siteId && $storeId) {
                $matchesSite = SiteStore::query()
                    ->whereKey((int) $storeId)
                    ->where('site_id', (int) $siteId)
                    ->exists();

                if (! $matchesSite) {
                    $validator->errors()->add('assigned_store_id', __('The selected store does not belong to the selected site.'));
                }
            }

            // if (in_array($meterType, [EquipmentMeterType::Mileage->value, EquipmentMeterType::Both->value], true) && ! $this->filled('current_mileage')) {
            //     $validator->errors()->add('current_mileage', __('Current mileage is required for the selected meter type.'));
            // }

            // if (in_array($meterType, [EquipmentMeterType::HourMeter->value, EquipmentMeterType::Both->value], true) && ! $this->filled('current_hour_meter')) {
            //     $validator->errors()->add('current_hour_meter', __('Current hour meter is required for the selected meter type.'));
            // }
        });
    }
}
