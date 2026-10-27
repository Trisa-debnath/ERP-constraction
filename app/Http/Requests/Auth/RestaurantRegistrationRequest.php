<?php

namespace App\Http\Requests\Auth;

use App\Enums\DayOfWeek;
use App\Enums\PaymentType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class RestaurantRegistrationRequest extends BaseFormRequest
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
        // Inline fallbacks: if config:cache was run on VPS without env loaded,
        // config('setting.image_*') can return null, making the rule literally
        // "max:" or "mimes:" — which brick/math rejects with NumberFormatException.
        $imageMimes = (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic') ?: 'jpeg,jpg,png,gif,webp,heic';
        $imageMax   = (config('setting.image_max_size') ?: 2048) ?: 2048;

        return [
            // for user
            'name' => 'required|string|max:150',
            'phone_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => ['required', 'email', 'unique:users,email', 'email:rfc,dns'],
            'password' => ['required', 'string', 'min:8'],
            'profile_photo' => ['required', 'mimes:' . $imageMimes, 'max:' . $imageMax],

            // for restaurant
            'restaurant_name' => 'required|string|max:150',
            'whatsapp_phone_code' => 'required|string|max:10',
            'whatsapp_phone' => 'required|string|max:20',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'district_id' => [
                'required',
                Rule::exists('districts', 'id')
                    ->where('city_id', $this->city_id),
            ],
            'zone_id' => [
                'required',
                Rule::exists('zones', 'id')
                    ->where('district_id', $this->district_id),
            ],

            'description' => 'nullable|string|max:500',
            'logo' => ['required', 'mimes:' . $imageMimes, 'max:' . $imageMax],
            'cover_image' => ['required', 'mimes:' . $imageMimes, 'max:' . $imageMax],

            // for cuisine and price range
            'cuisines'     => 'required|array',
            'cuisines.*'   => 'required|exists:cuisine_types,id',
            'price_ranges' => 'required|array',
            'price_ranges.*' => 'required|exists:price_ranges,id',


            // for opening hours
            'hours' => 'required|array|min:1|max:' . count(DayOfWeek::getValues()),
            'hours.*.day' => 'required|distinct|in:' . implode(',', DayOfWeek::getValues()),
            'hours.*.open_time' => 'required|date_format:g:i A',
            'hours.*.close_time' => 'required|date_format:g:i A|after:hours.*.open_time',
            'hours.*.last_order_time' => 'required|date_format:g:i A|after:hours.*.open_time|before:hours.*.close_time',
            'hours.*.avg_preparation_time_minutes' => 'required|integer|min:0',

            //areas
            'delivery_radius_km' => 'required|decimal:0,2',
            // for payment
            'payment_type' => 'required|in:' . implode(',', PaymentType::getValues()),
            'provider_name' => 'required|string|max:100',
            'account_name' => 'required|string|max:150',
            'account_number' => 'required|string|max:255',
            'tax_id_number' => 'nullable|string|max:100',
            'business_license_number' => 'nullable|string|max:100',
        ];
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
            'profile_photo' => 'Owner Photo',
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
            'hours' => 'Hours',
            'open_time' => 'Open Time',
            'close_time' => 'Close Time',
            'date' => 'Date',
            'reason' => 'Reason',
            'cuisines' => 'Cuisines',
            'price_ranges' => 'Price Ranges',
            'zone_id' => 'Zone',
            'delivery_radius_km' => 'Delivery Radius Km',
            'tax_id_number' => 'Tax ID Number',
            'business_license_number' => 'Business License Number',
            'payment_type' => 'Payment Type',
            'provider_name' => 'Provider Name',
            'account_name' => 'Account Name',
            'account_number' => 'Account Number',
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
            'email.required' => __('Email is required.'),
            'email.email' => __('Email must be a valid email address.'),
            'email.max' => __('Email must be less than 255 characters.'),
            'phone_code.required' => __('Phone Code is required.'),
            'phone_code.string' => __('Phone Code must be a string.'),
            'phone.required' => __('Phone is required.'),
            'phone.string' => __('Phone must be a string.'),
            'phone.max' => __('Phone must be less than 15 characters.'),
            'phone.unique' => __('Phone has already been taken.'),
            'profile_photo.image' => __('Owner Photo must be an image.'),
            'profile_photo.mimes' => __('Owner Photo must be a file of type:'. (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic')),
            'profile_photo.max' => __('Owner Photo must be less than'. (config('setting.image_max_size') ?: 2048)),
            'whatsapp_phone_code.required' => __('WhatsApp Phone Code is required.'),
            'whatsapp_phone_code.string' => __('WhatsApp Phone Code must be a string.'),
            'whatsapp_phone.required' => __('WhatsApp Phone is required.'),
            'whatsapp_phone.string' => __('WhatsApp Phone must be a string.'),
            'whatsapp_phone.max' => __('WhatsApp Phone must be less than 15 characters.'),
            'logo.required' => __('Logo is required.'),
            'logo.image' => __('Logo must be an image.'),
            'logo.mimes' => __('Logo must be a file of type'. (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic')),
            'logo.max' => __('Logo must be less than'. (config('setting.image_max_size') ?: 2048)),
            'cover_image.required' => __('Cover image is required.'),
            'cover_image.image' => __('Cover image must be an image.'),
            'cover_image.mimes' => __('Cover image must be a file of type'. (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic')),
            'cover_image.max' => __('Cover image must be less than'. (config('setting.image_max_size') ?: 2048)),
            'latitude.numeric' => __('Latitude must be a number.'),
            'latitude.between' => __('Latitude must be between -90 and 90.'),
            'longitude.between' => __('Longitude must be between -180 and 180.'),
            'address.required' => __('Address is required.'),
            'address.string' => __('Address must be a string.'),
            'address.max' => __('Address must be less than 255 characters.'),
            'hours.required' => __('Hours are required.'),
            'hours.*.day.required' => __('Day is required.'),
            'hours.*.day.in' => __('Day must be one of: ' . implode(',', DayOfWeek::getValues())),
            'hours.*.day.distinct' => __('Each day can only be used once.'),
            'hours.*.open_time.required' => __('Open Time is required.'),
            'hours.*.close_time.required' => __('Close Time is required.'),
            'hours.*.close_time.after' => __('Close Time must be after Open Time.'),
            'hours.*.last_order_time.required' => __('Last Order Time is required.'),
            'hours.*.last_order_time.after' => __('Last Order Time must be after Open Time.'),
            'hours.*.last_order_time.before' => __('Last Order Time must be before Close Time.'),
            'description.string' => __('Description must be a string.'),
            'description.max' => __('Description must be less than 500 characters.'),
            'cuisines.required' => __('Cuisines are required.'),
            'cuisines.*.required' => __('Cuisine is required.'),
            'cuisines.*.exists' => __('Cuisine does not exist.'),
            'price_ranges.required' => __('Price Ranges are required.'),
            'price_ranges.*.required' => __('Price Range is required.'),
            'price_ranges.*.exists' => __('Price Range does not exist.'),
            'tax_id_number.string' => __('Tax ID Number must be a string.'),
            'business_license_number.string' => __('Business License Number must be a string.'),
            'payment_type.required' => __('Payment Type is required.'),
            'payment_type.in' => __('Payment Type must be one of: ' . implode(',', PaymentType::getValues())),
            'provider_name.required' => __('Provider Name is required.'),
            'provider_name.string' => __('Provider Name must be a string.'),
            'provider_name.max' => __('Provider Name must be less than 255 characters.'),
            'provider_number.required' => __('Provider Number is required.'),
            'provider_number.string' => __('Provider Number must be a string.'),
            'provider_number.max' => __('Provider Number must be less than 255 characters.'),
            'account_name.required' => __('Account Name is required.'),
            'account_name.string' => __('Account Name must be a string.'),
            'account_name.max' => __('Account Name must be less than 255 characters.'),
            'account_number.required' => __('Account Number is required.'),
            'account_number.string' => __('Account Number must be a string.'),
            'account_number.max' => __('Account Number must be less than 255 characters.'),
            'delivery_radius_km.numeric' => __('Delivery Radius must be a number.'),
        ];
    }
}
