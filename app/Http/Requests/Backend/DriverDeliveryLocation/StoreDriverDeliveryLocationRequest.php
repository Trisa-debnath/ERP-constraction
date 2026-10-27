<?php

namespace App\Http\Requests\Backend\DriverDeliveryLocation;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Support\Arr;

class StoreDriverDeliveryLocationRequest extends BaseFormRequest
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
            'driver_id' => ['required', 'exists:drivers,id'],
            'zone_id' => ['required', 'exists:zones,id'],
        ];
    }
    /**
     * Attributes
     */
    public function attributes(): array
    {
        return [
            'driver_id' => 'Driver ID',
            'zone_id' => 'Zone ID'
        ];
    }
    /**
     *
     * Validation message
     * @return array
     */
    public function messages(): array
    {
        return [
            'driver_id.required' => 'This Driver is required',
            'driver_id.exists' => 'This Driver Does not exists',

            'zone_id.required' => 'This Zone is required',
            'zone_id.exists' => 'This Zone Does not exists',
        ];
    }
}
