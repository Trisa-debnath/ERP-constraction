<?php

namespace App\Http\Requests\Backend\Occupancy;

use App\Http\Requests\BaseFormRequest;

class OccupancyTransferRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'exists:sites,id'],
            'allocation_area' => ['nullable', 'string', 'max:255'],
            'transfer_date' => ['required', 'date'],
            'expected_release_date' => ['nullable', 'date', 'after_or_equal:transfer_date'],
            'reason' => ['required', 'string'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
