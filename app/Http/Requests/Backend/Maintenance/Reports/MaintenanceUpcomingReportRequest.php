<?php

namespace App\Http\Requests\Backend\Maintenance\Reports;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceUpcomingReportRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'site_id'      => ['nullable', 'integer', 'exists:sites,id'],
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
        ];
    }
}
