<?php

namespace App\Http\Requests\Backend\CampaignStatus;

use App\Http\Requests\BaseFormRequest;

class StoreCampaignStatRequest extends BaseFormRequest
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
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'impressions' => ['nullable', 'integer', 'min:0'],
            'clicks' => ['nullable', 'integer', 'min:0'],
            'orders' => ['nullable', 'integer', 'min:0'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'campaign_id' => 'Campaign ID',
            'impressions' => 'Impressions',
            'clicks' => 'Clicks',
            'orders' => 'Orders',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'campaign_id.required' => __('Campaign ID is required'),
            'campaign_id.exists' => __('Campaign ID does not exist'),
            'impressions.integer' => __('Impressions must be an integer'),
            'impressions.min' => __('Impressions must be greater than or equal to 0'),
            'clicks.integer' => __('Clicks must be an integer'),
            'clicks.min' => __('Clicks must be greater than or equal to 0'),
            'orders.integer' => __('Orders must be an integer'),
            'orders.min' => __('Orders must be greater than or equal to 0'),
        ];
    }
}
