<?php

namespace App\Http\Requests\Backend\AuditLog;

use App\Http\Requests\BaseFormRequest;

class UpdateAuditLogRequest extends BaseFormRequest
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
            'user_id' => ['sometimes', 'exists:users,id'],
            'action' => ['sometimes', 'string', 'max:255'],
            'entity' => ['sometimes', 'string', 'max:255'],
            'entity_id' => ['sometimes', 'integer'],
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
            'user_id.exists' => __('User ID does not exist'),
            'action.string' => __('Action must be a string'),
            'action.max' => __('Action must not exceed 255 characters'),
            'entity.string' => __('Entity must be a string'),
            'entity.max' => __('Entity must not exceed 255 characters'),
            'entity_id.integer' => __('Entity ID must be an integer'),
        ];
    }
}
