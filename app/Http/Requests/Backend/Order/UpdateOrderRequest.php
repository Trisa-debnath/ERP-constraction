<?php

namespace App\Http\Requests\Backend\Order;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentMethod;
use App\Http\Requests\BaseFormRequest;

class UpdateOrderRequest extends BaseFormRequest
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
            'customer_id' => ['sometimes', 'required', 'exists:users,id'],
            'restaurant_id' => ['sometimes', 'required', 'exists:restaurants,id'],
            'driver_id' => ['sometimes', 'nullable', 'exists:drivers,id'],
            'code' => ['sometimes', 'required', 'string', 'max:255'],
            'type' => ['sometimes', 'required', 'string', 'in:' . implode(',', OrderType::getValues())],
            'status' => ['sometimes', 'required', 'string', 'in:' . implode(',', OrderStatus::getValues())],
            'payment_method' => ['sometimes', 'required', 'string', 'in:' . implode(',', PaymentMethod::getValues())],
            'subtotal' => ['sometimes', 'required', 'numeric', 'min:0'],
            'delivery_fee' => ['sometimes', 'required', 'numeric', 'min:0'],
            'service_fee' => ['sometimes', 'required', 'numeric', 'min:0'],
            'discount' => ['sometimes', 'required', 'numeric', 'min:0'],
            'total' => ['sometimes', 'required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'customer_id' => 'Customer ID',
            'restaurant_id' => 'Restaurant ID',
            'driver_id' => 'Driver ID',
            'code' => 'Order Code',
            'type' => 'Order Type',
            'status' => 'Status',
            'payment_method' => 'Payment Method',
            'subtotal' => 'Subtotal',
            'delivery_fee' => 'Delivery Fee',
            'service_fee' => 'Service Fee',
            'discount' => 'Discount',
            'total' => 'Total',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => __('Customer ID is required'),
            'customer_id.exists' => __('Customer ID does not exist'),
            'restaurant_id.required' => __('Restaurant ID is required'),
            'restaurant_id.exists' => __('Restaurant ID does not exist'),
            'driver_id.exists' => __('Driver ID does not exist'),
            'code.required' => __('Order code is required'),
            'type.required' => __('Order type is required'),
            'type.in' => __('Order type must be either Food or Express'),
            'status.required' => __('Status is required'),
            'status.in' => __('Invalid status'),
            'payment_method.required' => __('Payment method is required'),
            'payment_method.in' => __('Invalid payment method'),
            'subtotal.required' => __('Subtotal is required'),
            'subtotal.numeric' => __('Subtotal must be a number'),
            'subtotal.min' => __('Subtotal must be at least 0'),
            'delivery_fee.required' => __('Delivery fee is required'),
            'delivery_fee.numeric' => __('Delivery fee must be a number'),
            'delivery_fee.min' => __('Delivery fee must be at least 0'),
            'service_fee.required' => __('Service fee is required'),
            'service_fee.numeric' => __('Service fee must be a number'),
            'service_fee.min' => __('Service fee must be at least 0'),
            'discount.required' => __('Discount is required'),
            'discount.numeric' => __('Discount must be a number'),
            'discount.min' => __('Discount must be at least 0'),
            'total.required' => __('Total is required'),
            'total.numeric' => __('Total must be a number'),
            'total.min' => __('Total must be at least 0'),
        ];
    }
}
