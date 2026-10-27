<?php

namespace App\Http\Requests\Backend\Driver;

use App\Http\Requests\BaseFormRequest;

class StoreDriverRequest extends BaseFormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'phone_code' => 'required|string|max:10',
            'password' => 'required|string|min:6',
            'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            //driver specific fields
            'whatsapp_code' => 'nullable|string|max:10',
            'whatsapp' => 'nullable|string|max:20|unique:drivers,whatsapp',
            'status' => 'required|string|max:100',
            'rating' => 'required|numeric|min:0|max:5',
            'vehicle_model' => 'required|string|max:100',
            'chasis_number' => 'required|string|max:100',
            'license_number' => 'required|string|max:100',
            'id_card'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'driving_license'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'vehicle_insurance'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'city_id' => 'required|exists:cities,id',
            'district_id' => 'required|exists:districts,id',

            // delivery zone (single)
            'zone_id' => 'required|exists:zones,id',
            // location fields
            'address' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'phone_code' => 'Phone Code',
            'password' => 'Password',
            'profile_photo' => 'Profile Photo',
            'whatsapp_code' => 'WhatsApp Code',
            'whatsapp' => 'WhatsApp',
            'vehicle_model' => 'Vehicle Model',
            'chasis_number' => 'Chasis Number',
            'license_number' => 'License Number',
            'id_card' => 'ID Card',
            'driving_license' => 'Driving License',
            'vehicle_insurance' => 'Vehicle Insurance',
            'city_id' => 'City',
            'district_id' => 'District',
            'zone_id' => 'Zone',
            'address' => 'Address',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'status' => 'Status',
            'rating' => 'Rating',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Name is required'),
            'name.string' => __('Name must be a string'),
            'name.max' => __('Name must be less than 255 characters'),
            'email.required' => __('Email is required'),
            'email.email' => __('Email must be a valid email address'),
            'email.unique' => __('Email has already been taken'),
            'phone.required' => __('Phone is required'),
            'phone.string' => __('Phone must be a string'),
            'phone.max' => __('Phone must be less than 20 characters'),
            'phone.unique' => __('Phone has already been taken'),
            'phone_code.required' => __('Phone Code is required'),
            'phone_code.string' => __('Phone Code must be a string'),
            'phone_code.max' => __('Phone Code must be less than 10 characters'),
            'password.required' => __('Password is required'),
            'password.string' => __('Password must be a string'),
            'password.min' => __('Password must be at least 6 characters'),
            'profile_photo.required' => __('Profile Photo is required'),
            'profile_photo.image' => __('Profile Photo must be an image'),
            'profile_photo.mimes' => __('Profile Photo must be a file of type: jpg, jpeg, png'),
            'profile_photo.max' => __('Profile Photo must not exceed 2MB'),
            'whatsapp_code.string' => __('WhatsApp Code must be a string'),
            'whatsapp_code.max' => __('WhatsApp Code must be less than 10 characters'),
            'whatsapp.string' => __('WhatsApp must be a string'),
            'whatsapp.max' => __('WhatsApp must be less than 20 characters'),
            'whatsapp.unique' => __('WhatsApp has already been taken'),
            'vehicle_model.required' => __('Vehicle Model is required'),
            'vehicle_model.string' => __('Vehicle Model must be a string'),
            'vehicle_model.max' => __('Vehicle Model must be less than 100 characters'),
            'chasis_number.required' => __('Chasis Number is required'),
            'chasis_number.string' => __('Chasis Number must be a string'),
            'chasis_number.max' => __('Chasis Number must be less than 100 characters'),
            'license_number.required' => __('License Number is required'),
            'license_number.string' => __('License Number must be a string'),
            'license_number.max' => __('License Number must be less than 100 characters'),
             'id_card.required' => __('ID Card is required'),
            'id_card.image' => __('ID Card must be an image'),
            'id_card.mimes' => __('ID Card must be a file of type: jpg, jpeg, png'),
            'id_card.max' => __('ID Card must not exceed 2MB'),
            'driving_license.required' => __('Driving License is required'),
            'driving_license.image' => __('Driving License must be an image'),
            'driving_license.mimes' => __('Driving License must be a file of type: jpg, jpeg, png'),
            'driving_license.max' => __('Driving License must not exceed 2MB'),
            'vehicle_insurance.required' => __('Vehicle Insurance is required'),
            'vehicle_insurance.image' => __('Vehicle Insurance must be an image'),
            'vehicle_insurance.mimes' => __('Vehicle Insurance must be a file of type: jpg, jpeg, png'),
            'vehicle_insurance.max' => __('Vehicle Insurance must not exceed 2MB'),
            'city_id.required' => __('City is required'),
            'city_id.exists' => __('Selected City is invalid'),
            'district_id.required' => __('District is required'),
            'district_id.exists' => __('Selected District is invalid'),
            'zone_id.required' => __('Zone is required'),
            'zone_id.exists' => __('Selected Zone is invalid'),
            'address.required' => __('Address is required'),
            'address.string' => __('Address must be a string'),
            'address.max' => __('Address must be less than 255 characters'),
            'latitude.required' => __('Latitude is required'),
            'latitude.numeric' => __('Latitude must be a number'),
            'longitude.required' => __('Longitude is required'),
            'longitude.numeric' => __('Longitude must be a number'),
            'status.string' => __('Status must be a string'),
            'status.max' => __('Status must be less than 100 characters'),
            'rating.numeric' => __('Rating must be a number'),
            'rating.min' => __('Rating must be greater than or equal to 0'),
            'rating.max' => __('Rating must be less than or equal to 5'),
        ];
    }
}
