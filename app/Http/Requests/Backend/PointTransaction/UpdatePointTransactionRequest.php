<?php

namespace App\Http\Requests\Backend\PointTransaction;

use App\Http\Requests\BaseFormRequest;

class UpdatePointTransactionRequest extends BaseFormRequest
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
            'points' => ['sometimes', 'required', 'integer'],
            'action' => ['sometimes', 'required', 'string', 'max:255'],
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
            'action' => 'Action',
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
            'action.required' => __('Action is required'),
            'action.string' => __('Action must be a string'),
            'action.max' => __('Action may not be greater than 255 characters'),
        ];
    }
}
