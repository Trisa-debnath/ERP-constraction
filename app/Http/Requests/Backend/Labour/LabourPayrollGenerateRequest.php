<?php

namespace App\Http\Requests\Backend\Labour;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class LabourPayrollGenerateRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'integer', Rule::exists('sites', 'id')],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
        ];
    }
}
