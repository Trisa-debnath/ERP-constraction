<?php

namespace App\Http\Requests\Backend;

use App\Http\Requests\BaseFormRequest;

class UpdateOrderRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'sometimes|required|string|unique:orders,code,' . $this->route('order'),
            'type' => 'sometimes|required|in:Food,Express',
            'status' => 'sometimes|required|in:Created,PaymentPending,Confirmed,RestaurantAccepted,Preparing,Ready,DriverAssigned,DriverAccepted,PickedUp,InTransit,Delivered,Completed,Settled,Cancelled',
            'payment_method' => 'sometimes|required|in:Wallet,Online,CashOnDelivery',
            'subtotal' => 'sometimes|required|numeric|min:0',
            'delivery_fee' => 'sometimes|required|numeric|min:0',
            'service_fee' => 'sometimes|required|numeric|min:0',
            'discount' => 'sometimes|nullable|numeric|min:0',
            'total' => 'sometimes|required|numeric|min:0',
            'customer_id' => 'sometimes|required|exists:users,id',
            'restaurant_id' => 'sometimes|required|exists:restaurants,id',
            'driver_id' => 'sometimes|nullable|exists:drivers,id',
        ];
    }
}
