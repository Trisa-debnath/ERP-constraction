<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreEquipmentStatusHistoryRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'to_status' => ['required', Rule::in(array_keys(EquipmentStatus::manualOptions()))],
            'condition_status' => ['nullable', Rule::in(EquipmentCondition::values())],
            'changed_at' => ['required', 'date'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'current_location' => ['nullable', 'string', 'max:255'],
            'mileage_snapshot' => ['nullable', 'numeric', 'min:0'],
            'hour_meter_snapshot' => ['nullable', 'numeric', 'min:0'],
            'close_active_assignment' => ['nullable', 'boolean'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
