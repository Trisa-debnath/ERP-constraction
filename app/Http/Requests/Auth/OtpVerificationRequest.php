<?php

namespace App\Http\Requests\Auth;

use App\Enums\DeviceType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class OtpVerificationRequest extends BaseFormRequest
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
            'phone' => 'required|exists:users,phone',
            'otp' => [
                'required',
                Rule::exists('user_otps', 'otp')->where(function ($query) {
                    $query->where('phone', $this->phone);
                }),
            ],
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
            'phone' => 'Phone',
            'otp' => 'OTP',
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
            'phone.required' => __('The phone field is required.'),
            'phone.exists' => __('The phone does not exist.'),
            'otp.required' => __('The otp field is required.'),
            'otp.exists' => __('The otp does not exist.'),
            'fcm_token.string' => __('The fcm token must be a string.'),
            'fcm_token.max' => __('The fcm token may not be greater than 255 characters.'),
            'device_type.in' => __('The device type field is invalid. Allowed values: ' . implode(', ', DeviceType::getValues())),
            'device_name.string' => __('The device name must be a string.'),
            'device_name.max' => __('The device name may not be greater than 255 characters.'),
        ];
    }
}
