<?php

namespace App\Http\Requests\Backend\Referrels;

use App\Http\Requests\BaseFormRequest;

class UpdateReferralRequest extends BaseFormRequest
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
            'referrer_id' => ['sometimes', 'required', 'exists:users,id'],
            'referred_id' => ['sometimes', 'required', 'exists:users,id', 'different:referrer_id'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'referrer_id' => 'Referrer ID',
            'referred_id' => 'Referred ID',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'referrer_id.required' => __('Referrer ID is required'),
            'referrer_id.exists' => __('Referrer ID does not exist'),
            'referred_id.required' => __('Referred ID is required'),
            'referred_id.exists' => __('Referred ID does not exist'),
            'referred_id.different' => __('Referred ID must be different from Referrer ID'),
        ];
    }
}
