<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreEquipmentMovementRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'workflow_id' => ['required', 'integer', 'exists:approval_workflows,id'],
            'scenario' => ['required', Rule::in(['transfer', 'return'])],
            'destination_site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'movement_date' => ['required', 'date'],
            'movement_time' => ['required', 'date_format:H:i'],
            'mileage_reading' => ['nullable', 'numeric', 'min:0'],
            'hour_meter_reading' => ['nullable', 'numeric', 'min:0'],
            'machine_condition' => ['required', new Enum(EquipmentCondition::class)],
            'working_status' => ['required', new Enum(EquipmentStatus::class)],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
