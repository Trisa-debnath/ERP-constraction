<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Http\Requests\BaseFormRequest;

class StartEquipmentMaintenanceRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'started_at' => ['required', 'date'],
            'current_mileage' => ['nullable', 'numeric', 'min:0'],
            'current_hour_meter' => ['nullable', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
