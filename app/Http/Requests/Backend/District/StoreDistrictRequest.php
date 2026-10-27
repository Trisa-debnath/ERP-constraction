<?php

namespace App\Http\Requests\Backend\District;

use App\Http\Requests\BaseFormRequest;

class StoreDistrictRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Rules for validation
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:districts,name',
            'city_id' => 'required|exists:cities,id',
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
            'city_id' => __('City'),
            'address' => __('Address'),
            'distance' => __('Distance'),
            'latitude' => __('Latitude'),
            'longitude' => __('Longitude'),
        ];
    }
    /**
     * Show Validation message
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Name is required'),
            'city_id.required' => __('City is required'),
            'city_id.exists' => __('Selected city does not exist'),
            'address.required' => __('Address is required'),
            'latitude.required' => __('Latitude is required'),
            'longitude.required' => __('Longitude is required'),
        ];
    }
}
