<?php

namespace App\Http\Requests\Backend\DriverLocation;

use App\Http\Requests\BaseFormRequest;

class DriverLocationRequest extends BaseFormRequest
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
            'driver_id' => 'required|exists:drivers,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'driver_id' => 'Driver ID',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude'
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'driver_id.required' => ('Driver ID is required'),
            'driver_id.exists' => ('Driver ID does not exist'),
            'latitude.required' => ('Latitude is required'),
            'latitude.numeric' => ('Latitude must be a number'),
            'longitude.required' => ('Longitude is required'),
            'longitude.numeric' => ('Longitude must be a number'),
        ];
    }
}
