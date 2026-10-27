<?php

namespace App\Http\Requests\Auth;

use App\Enums\DeviceType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends BaseFormRequest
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
            'phone_code' => 'required',
            'phone' => 'required',
            'password' => 'required|string',
            'fcm_token' => 'nullable|string|max:255',
            'device_type' => ['nullable', Rule::in([DeviceType::Web->value, DeviceType::Android->value, DeviceType::Ios->value])],
            'device_name' => 'nullable|string|max:255',
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            // 'email' => 'Email',
            'phone' => 'Phone',
            'phone_code' => 'Phone Code',
            'password' => 'Password',
            'fcm_token' => 'FCM Token',
            'device_type' => 'Device Type',
            'device_name' => 'Device Name',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            // 'email.required' => __('The email field is required.'),
            // 'email.email' => __('The email must be a valid email address.'),
            'phone.required' => __('The phone field is required.'),
            'phone.max' => __('The phone field must not exceed 20 characters.'),
            'phone_code.required' => __('The phone code field is required.'),
            'password.required' => __('The password field is required.'),
            'device_name.max' => __('The device name may not be greater than 255 characters.'),
            'fcm_token.max' => __('The fcm token may not be greater than 255 characters.'),
            'device_type.in' => __('The device type field is invalid. Allowed values: ' . implode(', ', DeviceType::getValues())),
        ];
    }
}
