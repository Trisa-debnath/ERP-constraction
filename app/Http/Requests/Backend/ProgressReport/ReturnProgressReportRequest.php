<?php

namespace App\Http\Requests\Backend\ProgressReport;

use App\Http\Requests\BaseFormRequest;

class ReturnProgressReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'remarks' => ['required', 'string'],
        ];
    }
}
