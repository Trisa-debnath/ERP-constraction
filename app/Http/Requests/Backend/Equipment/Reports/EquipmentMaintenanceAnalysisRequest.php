<?php

namespace App\Http\Requests\Backend\Equipment\Reports;

use App\Enums\EquipmentMaintenanceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class EquipmentMaintenanceAnalysisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date_from'    => ['nullable', 'date'],
            'date_to'      => ['nullable', 'date', 'after_or_equal:date_from'],
            'site_id'      => ['nullable', 'integer', 'exists:sites,id'],
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
            'status'       => ['nullable', new Enum(EquipmentMaintenanceStatus::class)],
        ];
    }
}
