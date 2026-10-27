<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseFormRequest;

class OTPRequest extends BaseFormRequest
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
            'phone_code'=>'required|exists:users,phone_code'
        ];
    }
     /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'phone' => 'Phone',
            'phone_code' => 'Phone Code',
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
            'phone_code.required' => __('The phone code field is required.'),
            'phone_code.exists' => __('The phone code does not exist.'),
        ];
    }
}
