<?php

namespace App\Http\Requests\Backend\JuraBaseConfiguration;

use App\Http\Requests\BaseFormRequest;

class SaveGlobalConfigRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'base_rate'                 => ['required', 'numeric', 'min:0'],
            'price_per_km'              => ['required', 'numeric', 'min:0'],
            'price_per_min'             => ['required', 'numeric', 'min:0'],
            'min_fare'                  => ['required', 'numeric', 'min:0'],
            'max_fare'                  => ['required', 'numeric', 'min:0'],
            'surge_pricing_multiplier'  => ['boolean'],
            'service_fee'               => ['boolean'],
            'jura_serge_multiplier_id'  => ['nullable', 'integer', 'exists:jura_surge_multipliers,id'],
            'time_slot_ids'             => ['nullable', 'array'],
            'time_slot_ids.*'           => ['integer', 'exists:jura_specific_time_slots,id'],
            'fixed_fee'                 => ['nullable', 'numeric', 'min:0'],
            'percentage_fee'            => ['nullable', 'numeric', 'min:0'],
            'min_fee'                   => ['nullable', 'numeric', 'min:0'],
            'max_fee'                   => ['nullable', 'numeric', 'min:0'],
            'mixed_fee'                 => ['nullable', 'boolean'],
            'service_fee_type'          => ['nullable', 'string', 'in:fixed,percent,mixed'],
        ];
    }

    public function attributes(): array
    {
        return [
            'base_rate'                => 'Base Rate',
            'price_per_km'             => 'Price Per Kilometre',
            'price_per_min'            => 'Price Per Minute',
            'min_fare'                 => 'Minimum Fare',
            'max_fare'                 => 'Maximum Fare',
            'surge_pricing_multiplier' => 'Surge Pricing',
            'service_fee'              => 'Service Fee',
        ];
    }
}
