<?php

namespace App\Http\Requests\Backend\HR;

use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class DesignationRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $designationId = $this->route('designation')?->id;

        return [
            'department_id' => ['nullable', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => [
                'required',
                'string',
                'max:60',
                Rule::unique('designations', 'code')
                    ->where(fn ($query) => $query->where('department_id', $this->input('department_id')))
                    ->ignore($designationId),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }
}
