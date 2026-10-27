<?php

namespace App\Http\Requests\Backend\OrderItem;

use App\Http\Requests\BaseFormRequest;

class UpdateOrderItemRequest extends BaseFormRequest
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
            'order_id' => ['nullable', 'exists:orders,id'],
            'menu_id'  => ['nullable', 'exists:menus,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'price'    => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'order_id' => 'Order ID',
            'menu_id'  => 'Menu ID',
            'quantity' => 'Quantity',
            'price'    => 'Price',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'order_id.exists' => __('Order ID does not exist'),
            'menu_id.exists'  => __('Menu ID does not exist'),
            'quantity.integer' => __('Quantity must be an integer'),
            'quantity.min'    => __('Quantity must be at least 1'),
            'price.numeric'   => __('Price must be a number'),
            'price.min'       => __('Price must be at least 0'),
        ];
    }
}
