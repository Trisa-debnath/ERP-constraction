<?php

namespace App\Http\Requests\Backend\Equipment\Reports;

use Illuminate\Foundation\Http\FormRequest;

class EquipmentSiteDistributionReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id'     => ['nullable', 'integer', 'exists:sites,id'],
            'category_id' => ['nullable', 'integer', 'exists:equipment_categories,id'],
        ];
    }
}
