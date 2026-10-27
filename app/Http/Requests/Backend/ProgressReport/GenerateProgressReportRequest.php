<?php

namespace App\Http\Requests\Backend\ProgressReport;

use App\Enums\ProgressReportPeriodType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class GenerateProgressReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'exists:sites,id'],
            'period_type' => ['required', Rule::in(ProgressReportPeriodType::values())],
            'report_date' => ['required', 'date'],
        ];
    }
}
