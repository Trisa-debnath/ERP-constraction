<?php

namespace App\Http\Requests\Backend\MarketingCampaign;

use App\Enums\CampaignType;
use App\Enums\TargetAudience;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreMarketingCampaignRequest extends BaseFormRequest
{
    /**
     * Normalize optional promo code input before validation runs.
     */
    protected function prepareForValidation(): void
    {
        if ($this->input('promo_code_id') === '' || $this->input('promo_code_id') === '0') {
            $this->merge([
                'promo_code_id' => null,
            ]);
        }
    }

    /**
     * Allow authorized admin users to submit the create campaign form.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define validation rules for storing a marketing campaign.
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(CampaignType::getValues())],
            'target_audience' => ['required', Rule::in(TargetAudience::getValues())],
            'name' => ['required', 'string', 'max:255'],
            'promo_code_id' => ['nullable', 'exists:promo_codes,id'],
            'schedule_date_time' => ['required', 'date'],
            'description' => ['required', 'string'],
        ];
    }

    /**
     * Provide friendly field labels for validation feedback.
     */
    public function attributes(): array
    {
        return [
            'type' => 'Campaign type',
            'name' => 'Campaign name',
            'promo_code_id' => 'Promo code',
            'schedule_date_time' => 'Schedule date time',
            'target_audience' => 'Target audience',
            'description' => 'Description',
        ];
    }

    /**
     * Customize key validation messages used by the marketing campaign form.
     */
    public function messages(): array
    {
        return [
            'type.required' => __('Campaign type is required.'),
            'type.in' => __('Selected campaign type is invalid.'),
            'target_audience.required' => __('Target audience is required.'),
            'target_audience.in' => __('Selected target audience is invalid.'),
            'name.required' => __('Campaign name is required.'),
            'promo_code_id.exists' => __('Selected promo code does not exist.'),
            'schedule_date_time.required' => __('Schedule date time is required.'),
            'schedule_date_time.date' => __('Schedule date time must be a valid date.'),
            'description.required' => __('Description is required.'),
        ];
    }
}
