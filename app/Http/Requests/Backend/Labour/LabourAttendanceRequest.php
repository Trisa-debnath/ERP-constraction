<?php

namespace App\Http\Requests\Backend\Labour;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class LabourAttendanceRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'labour_id' => ['required', 'integer', Rule::exists('labourers', 'id')],
            'site_id' => ['required', 'integer', Rule::exists('sites', 'id')],
            'work_date' => ['required', 'date'],
            'present' => ['nullable', 'boolean'],
            'day_value' => ['nullable', 'numeric', 'min:0', 'max:1'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'present' => $this->boolean('present', true),
        ]);
    }
}
