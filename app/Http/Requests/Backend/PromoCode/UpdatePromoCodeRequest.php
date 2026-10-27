<?php

namespace App\Http\Requests\Backend\PromoCode;

use App\Enums\PromoType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdatePromoCodeRequest extends BaseFormRequest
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
        $promoCode = $this->route('promoCode');
        $promoCodeId = is_object($promoCode) ? $promoCode->id : $promoCode;

        return [
            'title' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:100', Rule::unique('promo_codes', 'code')->ignore($promoCodeId)],
            'type' => 'required|in:' . implode(',', PromoType::getValues()),
            'value' => 'required|numeric|min:0',
            'max_uses_limit' => 'required|numeric|min:0',
            'min_order_ammount' => 'required|numeric|min:0',
            'stated_at' => 'required|date',
            'expires_at' => 'required|date|after_or_equal:stated_at',
            'zones' => 'nullable|array',
            'zones.*' => 'integer|exists:zones,id|distinct',
            'is_new_users' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'restaurant_id' => 'nullable|exists:restaurants,id',
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'title' => 'Title',
            'code' => 'Code',
            'type' => 'Type',
            'value' => 'Value',
            'max_uses_limit' => 'Max Uses Limit',
            'min_order_ammount' => 'Min Order Amount',
            'stated_at' => 'Start At',
            'expires_at' => 'Expires At',
            'zones' => 'Zones',
            'is_new_users' => 'New Users Only',
            'is_active' => 'Status',
            'restaurant_id' => 'Restaurant',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'title.required' => __('Title is required'),
            'title.string' => __('Title must be a string'),
            'title.max' => __('Title must be less than 255 characters'),
            'code.required' => __('Code is required'),
            'code.string' => __('Code must be a string'),
            'code.unique' => __('Code already exists'),
            'code.max' => __('Code must be less than 100 characters'),
            'type.required' => __('Type is required'),
            'type.in' => __('Type must be a valid promo type'),
            'value.required' => __('Value is required'),
            'value.numeric' => __('Value must be a number'),
            'value.min' => __('Value must be greater than or equal to 0'),
            'max_uses_limit.required' => __('Max uses limit is required'),
            'max_uses_limit.numeric' => __('Max uses limit must be a number'),
            'max_uses_limit.min' => __('Max uses limit must be greater than or equal to 0'),
            'min_order_ammount.required' => __('Minimum order amount is required'),
            'min_order_ammount.numeric' => __('Minimum order amount must be a number'),
            'min_order_ammount.min' => __('Minimum order amount must be greater than or equal to 0'),
            'stated_at.required' => __('Start date is required'),
            'stated_at.date' => __('Start date must be a valid date'),
            'expires_at.required' => __('Expiry date is required'),
            'expires_at.date' => __('Expires At must be a valid date'),
            'expires_at.after_or_equal' => __('Expires At must be after or equal to Start At'),
            'zones.array' => __('Zones must be a valid list'),
            'zones.*.exists' => __('One or more selected zones are invalid'),
            'is_new_users.boolean' => __('New Users Only must be a boolean'),
            'is_active.boolean' => __('Status must be a boolean'),
            'restaurant_id.exists' => __('Selected restaurant is invalid'),
        ];
    }
}
