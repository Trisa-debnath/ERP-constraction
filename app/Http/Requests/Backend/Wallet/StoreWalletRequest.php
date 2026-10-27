<?php

namespace App\Http\Requests\Backend\Wallet;

use App\Http\Requests\BaseFormRequest;

class StoreWalletRequest extends BaseFormRequest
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
            'user_id' => ['required', 'exists:users,id'],
            'type' => ['required', 'string', 'in:Main,Cashback'],
            'balance' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'User ID',
            'type' => 'Type',
            'balance' => 'Balance',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => __('User ID is required'),
            'user_id.exists' => __('User ID does not exist'),
            'type.required' => __('Type is required'),
            'type.in' => __('Type must be either Main or Cashback'),
            'balance.numeric' => __('Balance must be a number'),
            'balance.min' => __('Balance must be at least 0'),
        ];
    }
}
