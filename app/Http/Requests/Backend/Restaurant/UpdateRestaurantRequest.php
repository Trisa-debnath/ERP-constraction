<?php

namespace App\Http\Requests\Backend\Restaurant;

use App\Enums\DayOfWeek;
use App\Enums\PaymentType;
use App\Models\Restaurant;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UpdateRestaurantRequest extends BaseFormRequest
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
        $currentRequest = request();
        $currentRoute = $currentRequest->route();

        $restaurantRouteParam = $this->route('restaurant') ?? $currentRoute?->parameter('restaurant');
        $restaurantId = $restaurantRouteParam instanceof Restaurant
            ? $restaurantRouteParam->id
            : (is_numeric($restaurantRouteParam)
                ? (int) $restaurantRouteParam
                : (int) ($this->input('restaurant_id')
                    ?? $currentRequest->input('restaurant_id')
                    ?? $this->segment(3)
                    ?? $currentRequest->segment(3)));

        $userId = $this->input('restaurant_user_id')
            ?? $currentRequest->input('restaurant_user_id')
            ?? $currentRequest->input('owner_id');

        if (!$userId && $restaurantId) {
            $userId = DB::table('restaurants')
                ->where('id', $restaurantId)
                ->value('owner_id');
        }

        return [
            // User Info
            'name' => 'sometimes|string|max:150',
            'phone_code' => 'sometimes|string|max:10',
            'phone' => 'sometimes|string|max:20',
            'email' => [
                'sometimes',
                'email:rfc,dns',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => 'nullable|string|min:6',

            // Restaurant Basic Info
            'restaurant_name' => 'sometimes|string|max:150',
            'whatsapp_phone_code' => 'sometimes|string|max:10',
            'whatsapp_phone' => 'sometimes|string|max:20',
            'latitude' => 'sometimes|numeric|between:-90,90',
            'longitude' => 'sometimes|numeric|between:-180,180',
            'address' => 'sometimes|string|max:255',
            'city_id' => 'sometimes|exists:cities,id',
            'district_id' => 'sometimes|exists:districts,id',

            // Media & Details
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'cover_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_currently_open_order' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',

            // Cuisines & Price Range
            'cuisines' => 'sometimes|array',
            'cuisines.*' => 'required_with:cuisines|exists:cuisine_types,id',
            'price_ranges' => 'sometimes|array',
            'price_ranges.*' => 'required_with:price_ranges|exists:price_ranges,id',

            // Opening Hours
            'days' => 'sometimes|array',
            'days.*' => 'required_with:days|in:' . implode(',', DayOfWeek::getValues()),
            'open_time' => 'sometimes|date_format:g:i A',
            'close_time' => 'sometimes|date_format:g:i A|after:open_time',
            'last_order_time' => 'sometimes|date_format:g:i A|after:open_time|before:close_time',
            'avg_preparation_time_minutes' => 'sometimes|integer',

            // Delivery Areas & Fees (Using decimal for 55.25 support)
            'areas' => 'sometimes|array',
            'areas.*' => 'required_with:areas|exists:zones,id',
            'delivery_radius_km' => 'sometimes|decimal:0,2',
            'delivery_fee' => 'nullable|decimal:0,2',

            // Payment Information
            'payment_type' => 'sometimes|in:' . implode(',', PaymentType::getValues()),
            'provider_name' => 'sometimes|string|max:100',
            'account_name' => 'sometimes|string|max:150',
            'account_number' => 'sometimes|string|max:255',
            'tax_id_number' => 'nullable|string|max:100',
            'business_license_number' => 'nullable|string|max:100',
            'is_primary' => 'nullable|boolean',
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'description' => 'Description',
            'logo' => 'Logo',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'address' => 'Address',
            'rating' => 'Rating',
            'is_active' => 'Is Active',
            'day' => 'Day',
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
            'name.string' => __('Name must be a string.'),
            'name.max' => __('Name must be less than 150 characters.'),
            'logo.image' => __('Logo must be an image.'),
            'logo.mimes' => __('Logo must be a file of type: jpg, png, jpeg.'),
            'logo.max' => __('Logo must be less than 2MB.'),
            'latitude.numeric' => __('Latitude must be a number.'),
            'latitude.between' => __('Latitude must be between -90 and 90.'),
            'longitude.between' => __('Longitude must be between -180 and 180.'),
            'date.date' => __('Date must be a valid date.'),
            'description.string' => __('Description must be a string.'),
            'rating.numeric' => __('Rating must be a number.'),
            'rating.min' => __('Rating must be greater than or equal to 0.'),
            'rating.max' => __('Rating must be less than or equal to 5.'),
            'is_active.boolean' => __('Is Active must be a boolean.'),
        ];
    }
}
