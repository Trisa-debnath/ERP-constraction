<?php

namespace App\Http\Requests\Backend\Occupancy;

use App\Http\Requests\BaseFormRequest;

class OccupancyReleaseRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'release_date' => ['required', 'date'],
            'reason' => ['required', 'string'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
