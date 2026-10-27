<?php

namespace App\Http\Requests\Backend\PointConfiguration;

use App\Http\Requests\BaseFormRequest;

class UpdatePointConfigurationRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'points_per_spent'    => ['required', 'integer', 'min:0'],
            'balance_per_point'   => ['required', 'numeric', 'min:0'],
            'daily_earning_limit' => ['required', 'integer', 'min:0'],
            'limit_per_action'    => ['required', 'integer', 'min:0'],
            'expiration_days'     => ['required', 'integer', 'min:0'],
            'referral_reward'     => ['required', 'integer', 'min:0'],
            'max_redeem_per_order' => ['required', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'points_per_spent'    => 'Points Per 100 XOF Spent',
            'balance_per_point'   => 'Balance Per Point',
            'daily_earning_limit' => 'Daily Earning Limit',
            'limit_per_action'    => 'Limit Per Action',
            'expiration_days'     => 'Expiration Days',
            'referral_reward'     => 'Referral Reward',
            'max_redeem_per_order' => 'Max Points Redemption Per Order',
        ];
    }

    public function messages(): array
    {
        return [
            'expiration_days.min' => 'Expiration days must be at least 1.',
        ];
    }
}
