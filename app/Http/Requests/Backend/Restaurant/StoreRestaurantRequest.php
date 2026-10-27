<?php

namespace App\Http\Requests\Backend\Restaurant;

use App\Enums\DayOfWeek;
use App\Enums\PaymentType;
use App\Http\Requests\BaseFormRequest;

class StoreRestaurantRequest extends BaseFormRequest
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
            // for user
            'name' => 'required|string|max:150',
            'phone_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'email' => ['required', 'email', 'unique:users,email', 'email:rfc,dns'],
            'password' => ['required', 'string', 'min:6'],

            // for restaurant
            'restaurant_name' => 'required|string|max:150',
            'whatsapp_phone_code' => 'required|string|max:10',
            'whatsapp_phone' => 'required|string|max:20',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'district_id' => 'required|exists:districts,id',

            'description' => 'nullable|string',
            'logo' => 'nullable',
            'cover_image' => 'nullable',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_currently_open_order' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',

            // for cuisine and price range
            'cuisines'     => 'required|array',
            'cuisines.*'   => 'required|exists:cuisine_types,id',
            'price_ranges' => 'required|array',
            'price_ranges.*' => 'required|exists:price_ranges,id',


            // for opening hours
            'days' => 'required|array',
            'days.*' => 'required|in:' . implode(',', DayOfWeek::getValues()),
            'open_time' => 'required|date_format:g:i A',
            'close_time' => 'required|date_format:g:i A|after:open_time',
            'last_order_time' => 'required|date_format:g:i A|after:open_time|before:close_time',
            'avg_preparation_time_minutes' => 'required|integer',

            //areas
            'areas' => 'required|array',
            'areas.*' => 'required|exists:zones,id',
            'delivery_radius_km' => 'nullable|decimal:0,2',
            'delivery_fee' => 'nullable|decimal:0,2',
            // for payment
            'payment_type' => 'required|in:' . implode(',', PaymentType::getValues()),
            'provider_name' => 'required|string|max:100',
            'account_name' => 'required|string|max:150',
            'account_number' => 'required|string|max:255',
            'tax_id_number' => 'nullable|string|max:100',
            'business_license_number' => 'nullable|string|max:100',
            'is_primary' => 'nullable',

        ];
    }
    public static function rulesByStep(int $step): array
    {
        return match ($step) {
            1 => [
                // user info
                'name' => 'required|string|max:150',
                'phone_code' => 'required|string|max:10',
                'phone' => 'required|string|max:20',
                'email' => ['required', 'email:rfc,dns', 'unique:users,email'],
                'password' => ['required', 'string', 'min:6'],

                // restaurant basic info
                'restaurant_name' => 'required|string|max:150',
                'whatsapp_phone_code' => 'required|string|max:10',
                'whatsapp_phone' => 'required|string|max:20',
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'address' => 'required|string|max:255',
                // 'location' => 'required|string|max:255',
                'city_id' => 'required|exists:cities,id',
                'district_id' => 'required|exists:districts,id',
                'zone_id' => 'nullable|exists:zones,id',
            ],

            2 => [
                'logo' => 'required|image|mimes:jpg,png,jpeg|max:2048',
                'cover_image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
                'profile_photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
                'description' => 'nullable|string',
                'cuisines'     => 'required|array',
                'cuisines.*'     => 'required|exists:cuisine_types,id',
                'price_ranges' => 'required|array',
                'price_ranges.*' => 'required|exists:price_ranges,id',
            ],

            3 => [
                //restaurant status
                'is_currently_open_order' => 'nullable|boolean',

                // opening hours + closure
                'days' => 'required|array',
                'days.*' => 'required|in:' . implode(',', DayOfWeek::getValues()),
                'open_time' => 'required|date_format:g:i A',
                'close_time' => 'required|date_format:g:i A|after:open_time',
                'last_order_time' => 'required|date_format:g:i A|after:open_time|before:close_time',
                'avg_preparation_time_minutes' => 'required|integer',
                // for delivery areas
                'areas' => 'required|array',
                'areas.*' => 'required|exists:zones,id',
                'delivery_radius_km' => 'required|decimal:0,2',
                'delivery_fee' => 'nullable|decimal:0,2',
            ],

            4 => [
                // payment
                'payment_type' => 'required|in:' . implode(',', PaymentType::getValues()),
                'provider_name' => 'required|string|max:100',
                'account_name' => 'required|string|max:150',
                'account_number' => 'required|string|max:255',
                'tax_id_number' => 'nullable|string|max:100',
                'business_license_number' => 'nullable|string|max:100',
            ],

            default => [],
        };
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'restaurant_name' => 'Restaurant Name',
            'phone_code' => 'Phone Code',
            'phone' => 'Phone',
            'whatsapp_phone_code' => 'WhatsApp Phone Code',
            'whatsapp_phone' => 'WhatsApp Phone',
            'email' => 'Email',
            'description' => 'Description',
            'logo' => 'Logo',
            'cover_image' => 'Cover Image',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'address' => 'Address',
            'rating' => 'Rating',
            'is_active' => 'Is Active',
            'is_currently_open_order' => 'Is Currently Open Order',
            'days' => 'Days',
            'open_time' => 'Open Time',
            'close_time' => 'Close Time',
            'date' => 'Date',
            'reason' => 'Reason',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'owner_id.required' => __('Owner ID is required.'),
            'owner_id.exists' => __('Owner ID does not exist.'),
            'name.required' => __('Name is required.'),
            'name.string' => __('Name must be a string.'),
            'name.max' => __('Name must be less than 150 characters.'),
            'logo.image' => __('Logo must be an image.'),
            'logo.mimes' => __('Logo must be a file of type: jpg, png, jpeg.'),
            'logo.max' => __('Logo must be less than 2MB.'),
            'latitude.numeric' => __('Latitude must be a number.'),
            'latitude.between' => __('Latitude must be between -90 and 90.'),
            'longitude.between' => __('Longitude must be between -180 and 180.'),
            'address.required' => __('Address is required.'),
            'day.required' => __('Day is required.'),
            'open_time.required' => __('Open Time is required.'),
            'close_time.required' => __('Close Time is required.'),
            'date.required' => __('Date is required.'),
            'date.date' => __('Date must be a valid date.'),
            'reason.required' => __('Reason is required.'),
            'description.string' => __('Description must be a string.'),
            'rating.numeric' => __('Rating must be a number.'),
            'rating.min' => __('Rating must be greater than or equal to 0.'),
            'rating.max' => __('Rating must be less than or equal to 5.'),
            'is_active.boolean' => __('Is Active must be a boolean.'),

        ];
    }
}
