<?php

namespace App\Http\Requests\Backend\MarketingBanner;

use App\Enums\BannerStatus;
use App\Enums\BannerType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreMarketingBannerRequest extends BaseFormRequest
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
     *
     */

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            // 'type'       => ['required', Rule::in(BannerType::getValues())],
            'banner_id'     => ['required', 'mimes:' . (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic'), 'max:' . (config('setting.image_max_size') ?: 2048)],
            'status'        => ['required', Rule::in(BannerStatus::getValues())],
            'restaurant_id' => ['required', 'integer', 'exists:restaurants,id'],
            // 'redirect_url' => ['nullable', 'url', 'max:255'],
            'start_date'    => ['required', 'date'],
            'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
            'priority'      => ['required', 'integer', 'min:1'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */

    public function attributes(): array
    {
        return [
            'banner_id' => 'Banner image',
            'redirect_url' => 'Redirect URL',
            'start_date' => 'Start date',
            'end_date' => 'End date',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'banner_id.required' => __('Banner image is required.'),
            'banner_id.mimes' => __('Banner image must be a file of type: ' . (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic')),
            'banner_id.max' => __('Banner image size should not be greater than ' . (config('setting.image_max_size') ?: 2048) . 'kb.'),
            'status.required' => __('Status is required.'),
            'status.in' => __('Status must be one of the following: ' . implode(', ', BannerStatus::getValues())),
            'redirect_url.url' => __('Redirect URL must be a valid URL.'),
            'redirect_url.max' => __('Redirect URL must be less than 255 characters.'),
            'priority.required' => __('Priority is required.'),
            'priority.integer' => __('Priority must be an integer.'),
            'priority.min' => __('Priority must be greater than or equal to 1.'),
        ];
    }
}
