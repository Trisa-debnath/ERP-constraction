<?php

namespace App\Http\Requests\Backend\Message;

use App\Http\Requests\BaseFormRequest;

class UpdateMessageRequest extends BaseFormRequest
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
            'chat_id' => ['sometimes', 'required', 'exists:chats,id'],
            'sender_id' => ['sometimes', 'required', 'exists:users,id'],
            'message' => ['sometimes', 'required', 'string'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'chat_id' => 'Chat ID',
            'sender_id' => 'Sender ID',
            'message' => 'Message',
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
            'sender_id.required' => __('Sender ID is required'),
            'sender_id.exists' => __('Sender ID does not exist'),
            'message.required' => __('Message is required'),
            'message.string' => __('Message must be a string'),
        ];
    }
}
