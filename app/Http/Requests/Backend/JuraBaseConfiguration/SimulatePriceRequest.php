<?php

namespace App\Http\Requests\Backend\JuraBaseConfiguration;

use App\Http\Requests\BaseFormRequest;

class SimulatePriceRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'distance'         => ['required', 'numeric', 'min:0'],
            'duration'         => ['required', 'numeric', 'min:0'],
            'zone_id'          => ['nullable', 'integer', 'exists:zones,id'],
            'surge_multiplier' => ['nullable', 'numeric', 'min:1'],
            'service_fee_type' => ['nullable', 'in:fixed,percent,mixed'],
            'service_fee_val'  => ['nullable', 'numeric', 'min:0'],
            'service_fee_pct'  => ['nullable', 'numeric', 'min:0'],
            'with_service_fee' => ['boolean'],
            'with_surge'       => ['boolean'],
            'time_slot_bonus'  => ['nullable', 'numeric', 'min:0'],
            'base_rate'        => ['nullable', 'numeric', 'min:0'],
            'price_per_km'     => ['nullable', 'numeric', 'min:0'],
            'price_per_min'    => ['nullable', 'numeric', 'min:0'],
            'min_fare'         => ['nullable', 'numeric', 'min:0'],
            'max_fare'         => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'distance'         => 'Distance',
            'duration'         => 'Duration',
            'zone_id'          => 'Zone',
            'surge_multiplier' => 'Surge Multiplier',
            'service_fee_type' => 'Service Fee Type',
            'service_fee_val'  => 'Service Fee Amount',
            'service_fee_pct'  => 'Service Fee Percentage',
            'with_service_fee' => 'Apply Service Fee',
            'with_surge'       => 'Apply Surge',
            'time_slot_bonus'  => 'Time Slot Bonus',
            'base_rate'        => 'Base Rate',
            'price_per_km'     => 'Price Per KM',
            'price_per_min'    => 'Price Per Minute',
            'min_fare'         => 'Minimum Fare',
            'max_fare'         => 'Maximum Fare',
        ];
    }
}
