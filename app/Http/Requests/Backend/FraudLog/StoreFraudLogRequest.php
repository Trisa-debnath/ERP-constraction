<?php

namespace App\Http\Requests\Backend\FraudLog;

use App\Http\Requests\BaseFormRequest;

class StoreFraudLogRequest extends BaseFormRequest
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
            'user_id' => ['required', 'exists:users,id'],
            'type' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'User ID',
            'type' => 'Type',
            'description' => 'Description',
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
            'type.required' => __('Type is required'),
            'type.string' => __('Type must be a string'),
            'type.max' => __('Type must be less than 255 characters'),
            'description.string' => __('Description must be a string'),

        ];
    }
}
