<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentMaintenanceTriggerType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rules\Enum;

class EquipmentMaintenancePlanRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'plan_name' => ['required', 'string', 'max:180'],
            'maintenance_type' => ['required', 'string', 'max:150'],
            'trigger_type' => ['required', new Enum(EquipmentMaintenanceTriggerType::class)],
            'interval_days' => ['nullable', 'integer', 'min:1'],
            'interval_mileage' => ['nullable', 'numeric', 'min:0'],
            'interval_hours' => ['nullable', 'numeric', 'min:0'],
            'lead_days' => ['nullable', 'integer', 'min:0'],
            'lead_mileage' => ['nullable', 'numeric', 'min:0'],
            'lead_hours' => ['nullable', 'numeric', 'min:0'],
            'last_service_date' => ['nullable', 'date'],
            'last_service_mileage' => ['nullable', 'numeric', 'min:0'],
            'last_service_hour_meter' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
