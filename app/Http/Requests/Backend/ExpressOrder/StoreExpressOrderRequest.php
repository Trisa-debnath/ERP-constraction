<?php

namespace App\Http\Requests\Backend\ExpressOrder;

use App\Http\Requests\BaseFormRequest;

class StoreExpressOrderRequest extends BaseFormRequest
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
            'order_id' => ['required', 'exists:orders,id'],
            'total_discount' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'order_id' => 'Order ID',
            'total_discount' => 'Total Discount',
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
            'total_distance.min' => __('Total distance must be greater than or equal to 0'),
        ];
    }
}
