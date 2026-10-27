<?php

namespace App\Http\Requests\Backend\WalletTransaction;

use App\Http\Requests\BaseFormRequest;

class StoreWalletTransactionRequest extends BaseFormRequest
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
            'wallet_id' => ['required', 'exists:wallets,id'],
            'type' => ['required', 'string', 'in:Credit,Debit,Bonus,Refund,Withdrawal,TopUp,Block,Unblock'],
            'amount' => ['required', 'numeric'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'User ID',
            'wallet_id' => 'Wallet ID',
            'type' => 'Type',
            'amount' => 'Amount',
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
            'wallet_id.required' => __('Wallet ID is required'),
            'wallet_id.exists' => __('Wallet ID does not exist'),
            'type.required' => __('Type is required'),
            'type.in' => __('Invalid transaction type'),
            'amount.required' => __('Amount is required'),
            'amount.numeric' => __('Amount must be a number'),
        ];
    }
}
