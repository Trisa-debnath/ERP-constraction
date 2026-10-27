<?php

namespace App\Http\Requests\Backend\Occupancy;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class OccupancyAllocationRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'occupant_id' => [
                Rule::requiredIf(fn () => ! $this->route('occupant')),
                'nullable',
                'exists:occupants,id',
            ],
            'site_id' => ['required', 'exists:sites,id'],
            'allocation_area' => ['nullable', 'string', 'max:255'],
            'allocated_from' => ['required', 'date'],
            'expected_release_date' => ['nullable', 'date', 'after_or_equal:allocated_from'],
            'reason' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
