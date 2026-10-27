<?php

namespace App\Http\Requests\Backend\OrderItem;

use App\Http\Requests\BaseFormRequest;

class StoreOrderItemRequest extends BaseFormRequest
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
            'menu_id'  => ['required', 'exists:menus,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'price'    => ['required', 'numeric', 'min:0'],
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
            'order_id.required' => __('Order ID is required'),
            'order_id.exists'   => __('Order ID does not exist'),
            'menu_id.required'  => __('Menu ID is required'),
            'menu_id.exists'    => __('Menu ID does not exist'),
            'quantity.required' => __('Quantity is required'),
            'quantity.integer'  => __('Quantity must be an integer'),
            'quantity.min'      => __('Quantity must be at least 1'),
            'price.required'    => __('Price is required'),
            'price.numeric'     => __('Price must be a number'),
            'price.min'         => __('Price must be at least 0'),
        ];
    }
}
