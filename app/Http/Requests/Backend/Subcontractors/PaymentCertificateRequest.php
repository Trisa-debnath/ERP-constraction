<?php

namespace App\Http\Requests\Backend\Subcontractors;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class PaymentCertificateRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'work_done_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'advance_recovery' => ['nullable', 'numeric', 'min:0'],
            'period_from' => ['nullable', 'date'],
            'period_to' => ['nullable', 'date', 'after_or_equal:period_from'],
            'remarks' => ['nullable', 'string'],
        ];

        // contract_id is only chosen when creating a new certificate.
        if (! $this->route('certificate')) {
            $rules['contract_id'] = ['required', 'integer', Rule::exists('subcontractor_contracts', 'id')];
        }

        return $rules;
    }
}
