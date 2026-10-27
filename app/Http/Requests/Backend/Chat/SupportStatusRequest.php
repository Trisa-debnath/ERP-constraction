<?php

namespace App\Http\Requests\Backend\Chat;

use App\Enums\TicketStatus;
use App\Http\Requests\BaseFormRequest;

class SupportStatusRequest extends BaseFormRequest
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
            'ticket_status' => ['required','in:' . implode(',', TicketStatus::getValues())],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'chat_id' => 'Chat ID',
            'ticket_status' => 'Ticket Status',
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
            'ticket_status.required' => __('Ticket status is required'),
            'ticket_status.in' => __('Invalid ticket status'),
        ];
    }
}
