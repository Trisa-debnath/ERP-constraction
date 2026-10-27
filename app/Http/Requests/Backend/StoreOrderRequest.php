<?php

namespace App\Http\Requests\Backend;

use App\Http\Requests\BaseFormRequest;

class StoreOrderRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|unique:orders,code',
            'type' => 'required|in:Food,Express',
            'status' => 'required|in:Created,PaymentPending,Confirmed,RestaurantAccepted,Preparing,Ready,DriverAssigned,DriverAccepted,PickedUp,InTransit,Delivered,Completed,Settled,Cancelled',
            'payment_method' => 'required|in:Wallet,Online,CashOnDelivery',
            'subtotal' => 'required|numeric|min:0',
            'delivery_fee' => 'required|numeric|min:0',
            'service_fee' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'customer_id' => 'required|exists:users,id',
            'restaurant_id' => 'required|exists:restaurants,id',
            'driver_id' => 'nullable|exists:drivers,id',
        ];
    }
}
