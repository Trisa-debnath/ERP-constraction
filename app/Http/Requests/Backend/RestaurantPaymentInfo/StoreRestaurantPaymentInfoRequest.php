<?php

namespace App\Http\Requests\Backend\RestaurantPaymentInfo;

use App\Enums\PaymentType;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreRestaurantPaymentInfoRequest extends BaseFormRequest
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
        return [
            'restaurant_id' => ['required', 'exists:restaurants,id'],
            'payment_type' => ['required', Rule::in(PaymentType::getValues())],
            'provider_name' => ['required', 'string', 'max:100'],
            'account_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:255'],
            'is_primary' => ['boolean'],
        ];
    }
    /**
     * Validation Error message
     */
    public function messages(): array
    {
        return [
            'restaurant_id.required' => 'A restaurant must be selected.',
            'restaurant_id.exists' => 'The selected restaurant does not exist.',
            'payment_type.required' => 'Payment type is required.',
            'payment_type.in' => 'Payment type must be one of: '.implode(', ', PaymentType::getValues()),
            'provider_name.required' => 'Provider name is required.',
            'provider_name.max' => 'Provider name may not exceed 100 characters.',
            'account_name.required' => 'Account name is required.',
            'account_name.max' => 'Account name may not exceed 255 characters.',
            'account_number.required' => 'Account number is required.',
            'account_number.max' => 'Account number may not exceed 255 characters.',
            'is_primary.boolean' => 'Primary flag must be true or false.',
        ];
    }
    /**
     * Attribute set
     */
    public function attributes(): array
    {
        return [
            'restaurant_id' => 'Restaurant',
            'payment_type' => 'Payment type',
            'provider_name' => 'Provider name',
            'account_name' => 'Account name',
            'account_number' => 'Account number',
            'is_primary' => 'Primary status',
        ];
    }
}
