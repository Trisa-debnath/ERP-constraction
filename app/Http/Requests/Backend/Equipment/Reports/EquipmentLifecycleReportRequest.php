<?php

namespace App\Http\Requests\Backend\Equipment\Reports;

use Illuminate\Foundation\Http\FormRequest;

class EquipmentLifecycleReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
            'date_from'    => ['nullable', 'date'],
            'date_to'      => ['nullable', 'date', 'after_or_equal:date_from'],
        ];
    }
}
