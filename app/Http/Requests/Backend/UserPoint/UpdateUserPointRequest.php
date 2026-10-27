<?php

namespace App\Http\Requests\Backend\UserPoint;

use App\Http\Requests\BaseFormRequest;

class UpdateUserPointRequest extends BaseFormRequest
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
            'user_id' => ['sometimes', 'required', 'exists:users,id'],
            'points' => ['sometimes', 'required', 'integer', 'min:0'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'User ID',
            'points' => 'Points',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => __('User ID is required'),
            'user_id.exists' => __('User ID does not exist'),
            'points.required' => __('Points is required'),
            'points.integer' => __('Points must be an integer'),
            'points.min' => __('Points must be at least 0'),
        ];
    }
}
