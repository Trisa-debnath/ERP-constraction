<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\EquipmentMaintenanceStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rules\Enum;

class EquipmentMaintenanceReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
            'status' => ['nullable', new Enum(EquipmentMaintenanceStatus::class)],
        ];
    }
}
