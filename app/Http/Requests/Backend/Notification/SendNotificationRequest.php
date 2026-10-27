<?php

namespace App\Http\Requests\Backend\Notification;

use App\Enums\DeviceType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class SendNotificationRequest extends BaseFormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
            'url' => ['nullable', 'url', 'max:255'],
            'device_type' => ['required', Rule::in(DeviceType::getValues())],
            'send_to_all' => ['nullable', 'boolean'],
            'user' => ['nullable', 'array'],
            'user.*' => ['integer']
        ];
    }
     /**
     * Validation Message Show
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Title field is required',
            'title.max' => 'Title must be less than 150 characters',
            'title.string' => 'Title must be a string',
            'message.required' => 'Message field is required',
            'message.max' => 'Message must be less than 5000 characters',
            'device_type.required' => 'Device type field is required',
            'device_type.in' => 'Invalid device type. Allowed values: ' . implode(', ', DeviceType::getValues()),
            'user.*.integer' => 'User ID must be an integer',
            'user.*.exists' => 'User ID does not exist',
            'url.url' => 'Invalid URL format',
            'url.max' => 'URL must be less than 255 characters',
            'send_to_all.boolean' => 'Send to all field must be a boolean',
        ];
    }
    /**
     * Attributes
     */
    public function attributes(): array
    {
        return [
            'title' => 'Title',
            'message' => 'Message',
            'url' => 'URL',
            'device_type' => 'Device type',
            'send_to_all' => 'Send to all',
            'user' => 'User ID',
        ];
    }
}
