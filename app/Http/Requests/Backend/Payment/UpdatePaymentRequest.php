<?php

namespace App\Http\Requests\Backend\Payment;

use App\Http\Requests\BaseFormRequest;

class UpdatePaymentRequest extends BaseFormRequest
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
            'order_id' => 'sometimes|required|exists:orders,id',
            'user_id' => 'sometimes|required|exists:users,id',
            'amount' => 'sometimes|required|numeric|min:0',
            'method' => 'sometimes|required|in:Wallet,online,cashOnDelivery',
            'status' => 'sometimes|required|in:Pending,Paid,Failed,Refunded',
            'transaction_ref' => 'sometimes|required|string',
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'order_id' => 'Order ID',
            'user_id' => 'User ID',
            'amount' => 'Amount',
            'method' => 'Method',
            'status' => 'Status',
            'transaction_ref' => 'Transaction Reference',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'order_id.required' => __('Order ID is required'),
            'order_id.exists' => __('Order ID does not exist'),
            'user_id.required' => __('User ID is required'),
            'user_id.exists' => __('User ID does not exist'),
            'amount.required' => __('Amount is required'),
            'amount.numeric' => __('Amount must be a number'),
            'amount.min' => __('Amount must be greater than or equal to 0'),
            'method.required' => __('Method is required'),
            'method.in' => __('Method must be one of: Wallet, online, cashOnDelivery'),
            'status.required' => __('Status is required'),
            'status.in' => __('Status must be one of: Pending, Paid, Failed, Refunded'),
            'transaction_ref.required' => __('Transaction Reference is required'),
        ];
    }
}
