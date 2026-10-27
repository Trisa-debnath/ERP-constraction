<?php

namespace App\Http\Requests\Backend\MarketingSponsored;

use App\Enums\SponsoredStatus;
use App\Models\MarketingSpornsoredCampaingn;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateMarketingSponsoredRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'restaurant_id' => ['required', 'integer', 'exists:restaurants,id'],
            'spornsored_campaingn_id' => [
                'required',
                'integer',
                'exists:marketing_spornsored_campaingns,id',
                Rule::unique('marketing_sponsoreds', 'spornsored_campaingn_id')->ignore($this->route('marketingSponsored')?->id ?? $this->route('marketingSponsored')),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $campaign = MarketingSpornsoredCampaingn::query()->find($value);

                    if (! $campaign || (int) $campaign->restaurant_id !== (int) $this->integer('restaurant_id')) {
                        $fail(__('The selected campaign does not belong to the selected restaurant.'));
                    }
                },
            ],
            'position' => ['required', 'integer', 'min:1'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(SponsoredStatus::getValues())],
        ];
    }
}
