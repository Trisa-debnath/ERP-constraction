<?php

namespace App\Http\Requests\Backend\Reports;

use App\Enums\ProjectSiteReportType;
use App\Enums\ProjectStatus;
use App\Http\Requests\BaseFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class ProjectSiteReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'report' => ['nullable', Rule::in(array_keys(ProjectSiteReportType::options()))],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'site_manager_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'status' => ['nullable', Rule::in(ProjectStatus::values())],
            'delay_status' => ['nullable', Rule::in(['minor_delay', 'major_delay', 'critical_delay'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ];
    }
}
