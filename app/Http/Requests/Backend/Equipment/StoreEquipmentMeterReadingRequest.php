<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Http\Requests\BaseFormRequest;

class StoreEquipmentMeterReadingRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['required', 'integer', 'exists:equipment,id'],
            'reading_at' => ['required', 'date'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'mileage_reading' => ['nullable', 'numeric', 'min:0'],
            'hour_meter_reading' => ['nullable', 'numeric', 'min:0'],
            'location_snapshot' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
