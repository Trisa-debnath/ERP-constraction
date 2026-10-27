<?php

namespace App\Http\Requests\Backend\MarketingPackage;

use App\Enums\SponsoredStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreMarketingSponsoredCampaignRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'restaurant_id' => ['required', 'exists:restaurants,id'],
            'package_id' => ['required', 'exists:marketing_packages,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(SponsoredStatus::getValues())],
            'description' => ['nullable', 'string'],
        ];
    }
}
