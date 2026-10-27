<?php

namespace App\Http\Requests\Backend\Equipment\Reports;

use App\Enums\EquipmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class EquipmentLocationReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id'      => ['nullable', 'integer', 'exists:sites,id'],
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
            'status'       => ['nullable', new Enum(EquipmentStatus::class)],
        ];
    }
}
