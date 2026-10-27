<?php

namespace App\Http\Requests\Backend\JuraSurgeFeeConfiguration;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreJuraSurgeFeeConfigurationRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'zone_id'                  => ['required', 'integer', 'exists:zones,id'],
            'jura_serge_multiplier_id' => ['required', 'integer', 'exists:jura_surge_multipliers,id'],
            'min-fee'                  => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'max_fee'                  => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'fixed_fee'                => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'percentage_fee'           => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'mixed_fee'                => ['required', 'boolean'],
            'service_fee'              => ['required', 'boolean'],
        ];
    }
    /**
     * Attribute
     */
    public function attributes(): array
    {
        return [
            'zone_id'                  => 'Zone ID',
            'jura_serge_multiplier_id' => 'Jura Surge Multiplier Id',
            'min-fee'                  => 'Minimum Fee' ,
            'max_fee'                  => 'Maximum Fee',
            'fixed_fee'                => 'Dixed Fee',
            'percentage_fee'           => 'Percentage Fee',
            'mixed_fee'                => 'Mixed Fee',
            'service_fee'              => 'Service Fee'

        ];
    }
    /**
     * Validation message show
     */
    public function messages(): array
    {
        return [
            'zone_id.required' => 'Zone Id is required',
            'zone_id.exists' => 'Zone does not exists',

            'jura_serge_multiplier_id.required' => 'Jura serge multiplier Id is required',
            'jura_serge_multiplier_id.exists' => 'Jura serge multiplier does not exists',

            'min_fee.required' => 'Minimum Fee is required',
            'min_fee.float' => 'Minimum Fee must be float',

            'max_fee.required' => 'Maximum Fee is required',
            'max_fee.float' => 'Maximum Fee must be float',

            'fixed_fee.required' => 'Pr km is required',
            'fixed_fee.float' => 'Price per km must be float',

            'percentage_fee.required' => 'Percentage fee is required',
            'percentage_fee.float' => 'Percentage fee must be float',

            'mixed_fee.boolean' => 'Mixed Fee must be true or false',
            'service_fee.boolean' => 'Service Fee must be true or false',
        ];
    }
}
