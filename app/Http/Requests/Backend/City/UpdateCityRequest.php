<?php

namespace App\Http\Requests\Backend\City;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateCityRequest extends BaseFormRequest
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
        $id = $this->route('city');
        return [
            'name' => 'sometimes|string|max:255|unique:cities,name,' . $id,
            'address' => 'sometimes|string',
            'distance' => 'sometimes|numeric|between:0,9999.99',
            'latitude' => 'sometimes|numeric|between:-90,90',
            'longitude' => 'sometimes|numeric|between:-180,180',
        ];
    }
    /**
     * Attribute
     */
    public function attributes()
    {
        return [
            'name' => __('Name'),
            'address' => __('Address'),
            'distance' => __('Distance'),
            'latitude' => __('Latitude'),
            'longitude' => __('Longitude')
        ];
    }
    /**
     * Validation Message
     */
    public function messages()
    {
        return [
            'name.string' => __('Name Must be String'),
            'name.max' => __('Name at least 255 Character'),
            'name.unique' => __('Name already taken'),

            'latitude.between' => __('Latitude must be between -90 and 90'),
            'longitude.between' => __('Longitude must be between -180 and 180'),

        ];
    }
}
