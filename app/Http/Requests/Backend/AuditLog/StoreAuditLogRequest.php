<?php

namespace App\Http\Requests\Backend\AuditLog;

use App\Http\Requests\BaseFormRequest;

class StoreAuditLogRequest extends BaseFormRequest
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
            'action' => ['required', 'string', 'max:255'],
            'entity' => ['required', 'string', 'max:255'],
            'entity_id' => ['required', 'integer'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'User',
            'action' => 'Action',
            'entity' => 'Entity',
            'entity_id' => 'Entity ID',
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
            'action.required' => __('Action is required'),
            'action.string' => __('Action must be a string'),
            'action.max' => __('Action must not exceed 255 characters'),
            'entity.required' => __('Entity is required'),
            'entity.string' => __('Entity must be a string'),
            'entity.max' => __('Entity must not exceed 255 characters'),
            'entity_id.required' => __('Entity ID is required'),
            'entity_id.integer' => __('Entity ID must be an integer'),
        ];
    }
}
