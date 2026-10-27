<?php

namespace App\Http\Requests\Backend\JuraBaseConfiguration;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreJuraBaseConfigurationRequest extends BaseFormRequest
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
            'zone_id'                => ['nullable', 'integer', 'exists:zones,id'],
            'base_rate'              => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'price_per_km'           => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'price_per_min'          => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'min_fare'               => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'max_fare'               => ['required', 'float', 'regex:/^\d*(\.\d{2})?$/'],
            'surge_price_multiplier' => ['required', 'boolean'],

        ];
    }
    /**
     * Attribute
     */
    public function attributes():array
    {
        return [
                'zone_id'                => 'Zone ID',
                'base_rate'              => 'Base Rate',
                'price_per_km'           => 'Price Per Kilometer',
                'price_per_min'          => 'Price per Minute',
                'min_fare'               => 'Minimun Fare',
                'max_fare'               => 'Maximum Fare',
                'surge_price_multiplier' => 'Surge Price Multiplier'

        ];
    }
    /**
     * Validation message show
     */
    public function messages():array
    {
        return [
                'zone_id.exists'  => 'Zone does not exists',

                'base_rate.required' => 'Base rate is required',
                'base_rate.float'   => 'Base rate must be float',

                'price_per_km.required' => 'Price Per km is required',
                'price_per_km.float'   => 'Price per km must be float',


                'price_per_min.required' => 'Price Per min is required',
                'price_per_min.float'   => 'Price per min must be float',


                'min_fare.required' => 'Minimum Fare is required',
                'min_fare.float'   => 'Minimum Fare must be float',


                'max_fare.required' => 'Maxiimum Fare is required',
                'max_fare.float'   => 'Maximum Fare must be float',

                'surge_price_multiplier' => 'Surge Price MUltiplier must be true or false'

        ];
    }
}
