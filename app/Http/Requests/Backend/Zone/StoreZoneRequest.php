<?php

namespace App\Http\Requests\Backend\Zone;

use App\Http\Requests\BaseFormRequest;

class StoreZoneRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Authorization rules
     */
    public function rules(): array
    {
        return [
            'name'               => 'required|string|max:100|unique:zones,name',
            'address'            => 'required|string',
            'distance'           => 'required|numeric|min:0',
            'latitude'           => 'required|numeric|between:-90,90',
            'longitude'          => 'required|numeric|between:-180,180',
            'city_id'            => 'required|exists:cities,id',
            'district_id'        => 'required|exists:districts,id',
            'base_delivery_rate' => 'nullable|numeric|min:0',
            'zone_bonus'         => 'nullable|numeric|min:0',
            'peak_hour_bonus'    => 'boolean',
            'peak_start_time'    => 'nullable|date_format:H:i',
            'peak_end_time'      => 'nullable|date_format:H:i',
            'peak_bonus'         => 'nullable|numeric|min:0',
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
            'city_id' => __('City'),
            'district_id' => __('District'),
        ];
    }
    /**
     * Validation message show
     */
    public function messages(): array
    {
        return [
            'city_id.required' => __('City is required'),
            'district_id.required' => __('District is required'),
            'name.required' => __('Name is required'),
            'address.required' => __('Address is required'),
            'distance.required' => __('Distance is required'),
            'latitude.required' => __('Latitude is required'),
            'longitude.required' => __('Longitude is required'),
        ];
    }
}
