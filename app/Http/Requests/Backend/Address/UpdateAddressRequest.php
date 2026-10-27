<?php

namespace App\Http\Requests\Backend\Address;

use App\Http\Requests\BaseFormRequest;

class UpdateAddressRequest extends BaseFormRequest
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
     */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:200'],
            'address' => ['required', 'string', 'max:200'],
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'label' => 'Label',
            'address' => 'Address',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'label.required' => ('Label is required'),
            'address.required' => ('Address is required'),
            'latitude.between' => ('Latitude must be between -90 and 90'),
            'longitude.between' => ('Longitude must be between -180 and 180'),
        ];
    }
}
