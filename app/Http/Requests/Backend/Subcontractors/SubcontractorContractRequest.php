<?php

namespace App\Http\Requests\Backend\Subcontractors;

use App\Enums\SubcontractorContractStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class SubcontractorContractRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subcontractor_id' => ['required', 'integer', Rule::exists('subcontractors', 'id')],
            'site_id' => ['required', 'integer', Rule::exists('sites', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'scope_description' => ['nullable', 'string'],
            'contract_value' => ['required', 'numeric', 'min:0'],
            'retention_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'withholding_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'advance_amount' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(SubcontractorContractStatus::values())],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
