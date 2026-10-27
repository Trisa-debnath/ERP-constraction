<?php

namespace App\Http\Requests\Backend\Occupancy;

use App\Enums\OccupancyStatus;
use App\Enums\OccupantType;
use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class OccupancyReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'occupant_type' => ['nullable', Rule::in(OccupantType::values())],
            'occupant_status' => ['nullable', Rule::in(RecordStatus::values())],
            'allocation_status' => ['nullable', Rule::in(OccupancyStatus::values())],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'released_from' => ['nullable', 'date'],
            'released_to' => ['nullable', 'date', 'after_or_equal:released_from'],
            'search' => ['nullable', 'string', 'max:255'],
        ];
    }
}
