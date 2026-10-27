<?php

namespace App\Http\Requests\Backend\Zone;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateZoneRequest extends BaseFormRequest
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
        $zoneId = $this->route('zone');

        return [
            'name'               => 'sometimes|string|max:100|unique:zones,name,' . $zoneId,
            'address'            => 'sometimes|string',
            'distance'           => 'sometimes|numeric|min:0',
            'latitude'           => 'sometimes|numeric|between:-90,90',
            'longitude'          => 'sometimes|numeric|between:-180,180',
            'city_id'            => 'sometimes|exists:cities,id',
            'district_id'        => 'sometimes|exists:districts,id',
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
            'city_id' => __('City Id'),
            'district_id' => __('District Id'),
            'name' => __('Name'),
            'address' => __('Address'),
            'distance' => __('Distance'),
            'latitude' => __('Latitude'),
            'longitude' => __('Longitude'),
        ];
    }
    /**
     * validation message show
     */
    public function messages()
    {
        return [
            'name.string' => __('Name must be a string'),
            'name.max' => __('Name must be less than 100 characters'),
            'name.unique' => __('This zone name already exists'),
            'latitude.numeric' => __('Latitude must be a number'),
            'latitude.between' => __('Latitude must be between -90 and 90'),
            'longitude.numeric' => __('Longitude must be a number'),
            'longitude.between' => __('Longitude must be between -180 and 180'),
        ];
    }
}
