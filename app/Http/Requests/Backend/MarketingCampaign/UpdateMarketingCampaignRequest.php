<?php

namespace App\Http\Requests\Backend\MarketingCampaign;

use App\Enums\CampaignType;
use App\Enums\TargetAudience;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateMarketingCampaignRequest extends BaseFormRequest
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
     * Allow authorized admin users to submit the edit campaign form.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define validation rules for updating a marketing campaign.
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(CampaignType::getValues())],
            'target_audience' => ['required', Rule::in(TargetAudience::getValues())],
            'name' => ['required', 'string', 'max:255'],
            'promo_code_id' => ['nullable', 'exists:promo_codes,id'],
            'schedule_date_time' => ['required', 'date'],
            'total_sent' => ['nullable', 'numeric', 'min:0'],
            'total_opened' => ['nullable', 'numeric', 'min:0'],
            'total_clicked' => ['nullable', 'numeric', 'min:0'],
            'total_conversion' => ['nullable', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
        ];
    }

    /**
     * Provide friendly field labels for validation feedback.
     */
    public function attributes(): array
    {
        return [
            'promo_code_id' => 'Promo code',
            'schedule_date_time' => 'Schedule date time',
            'target_audience' => 'Target audience',
            'total_sent' => 'Total sent',
            'total_opened' => 'Total opened',
            'total_clicked' => 'Total clicked',
            'total_conversion' => 'Total conversion',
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
