<?php

namespace App\Http\Requests\Backend\City;

use App\Http\Requests\BaseFormRequest;

class StoreCityRequest extends BaseFormRequest
{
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
            'name' => 'required|string|max:255|unique:cities,name',
            'address' => 'required|string',
            'distance' => 'required|numeric|between:0,9999.99',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ];
    }
    /**
     * Return Attribute
     */
    public function attributes(): array
    {
        return [
            'name' => __('Name'),
            'address' => __('Address'),
            'distance' => __('Distance'),
            'latitude' => __('Latitude'),
            'longitude' => __('Longitude'),
        ];
    }
    /**
     * Show Validation messages
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Name is required'),
            'address.required' => __('Address is required'),
            'distance.required' => __('Distance is required'),
            'latitude.required' => __('Latitude is required'),
            'longitude.required' => __('Longitude is required'),
        ];
    }
}
