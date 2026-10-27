<?php

namespace App\Http\Requests\Backend\Chat;

use App\Http\Requests\BaseFormRequest;

class MessageAdminUserRequest extends BaseFormRequest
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
            'chat_id' => 'required|exists:support_user_admins,id',
            'message' => 'required|string',
            'reply_to' => 'nullable|exists:message_customer_admins,id',
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'chat_id' => 'Chat Id',
            'message' => 'Message',
            'reply_to' => 'Reply To',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'chat_id.required' => __('Chat ID is required'),
            'chat_id.exists' => __('Chat ID does not exist'),
            'message.required' => __('Message is required'),
            'reply_to.exists' => __('Reply ID does not exist'),
        ];
    }
}
