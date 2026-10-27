<?php

namespace App\Http\Requests\Backend\District;

use App\Http\Requests\BaseFormRequest;

class UpdateDistrictRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    /**
     * Validation Rules
     */
    public function rules(): array
    {
        $districtId = $this->route('district');

        return [
            'name' => 'sometimes|string|max:255|unique:districts,name,' . $districtId,
            'city_id' => 'sometimes|exists:cities,id',
            'address' => 'required|string',
            'distance' => 'sometimes|numeric|between:0,9999.99',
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
     * Validation message Show
     */
    public function messages(): array
    {
        return [
            'city_id.exists' => __('Selected city does not exist'),
        ];
    }
}
