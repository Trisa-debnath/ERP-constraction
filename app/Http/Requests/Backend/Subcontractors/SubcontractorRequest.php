<?php

namespace App\Http\Requests\Backend\Subcontractors;

use App\Enums\RecordStatus;
use App\Enums\SubcontractorType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class SubcontractorRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subcontractorId = $this->route('subcontractor')?->id;

        return [
            'subcontractor_code' => ['required', 'string', 'max:80', Rule::unique('subcontractors', 'subcontractor_code')->ignore($subcontractorId)],
            'name' => ['required', 'string', 'max:200'],
            'type' => ['required', Rule::in(SubcontractorType::values())],
            'contact_person' => ['nullable', 'string', 'max:180'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:180'],
            'address' => ['nullable', 'string'],
            'kra_pin' => ['nullable', 'string', 'max:60'],
            'id_passport_no' => ['nullable', 'string', 'max:80'],
            'is_vat_registered' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_vat_registered' => $this->boolean('is_vat_registered'),
        ]);
    }
}
