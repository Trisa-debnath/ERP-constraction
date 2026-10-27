<?php

namespace App\Http\Requests\Backend\Review;

use App\Http\Requests\BaseFormRequest;

class UpdateReviewRequest extends BaseFormRequest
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
            'order_id' => ['sometimes', 'required', 'exists:orders,id'],
            'user_id' => ['sometimes', 'required', 'exists:users,id'],
            'restaurant_id' => ['sometimes', 'required', 'exists:restaurants,id'],
            'driver_id' => ['sometimes', 'required', 'exists:drivers,id'],
            'rating' => ['sometimes', 'required', 'integer', 'min:1', 'max:5'],
            'comment' => ['sometimes', 'nullable', 'string'],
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
            'restaurant_id' => 'Restaurant ID',
            'driver_id' => 'Driver ID',
            'rating' => 'Rating',
            'comment' => 'Comment',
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
            'restaurant_id.required' => __('Restaurant ID is required'),
            'restaurant_id.exists' => __('Restaurant ID does not exist'),
            'driver_id.required' => __('Driver ID is required'),
            'driver_id.exists' => __('Driver ID does not exist'),
            'rating.required' => __('Rating is required'),
            'rating.integer' => __('Rating must be an integer'),
            'rating.min' => __('Rating must be at least 1'),
            'rating.max' => __('Rating must be at most 5'),
            'comment.string' => __('Comment must be a string'),
        ];
    }
}
