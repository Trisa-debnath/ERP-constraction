<?php

namespace App\Http\Requests\Backend\Notification;

use App\Enums\NotificationChannel;
use App\Enums\NotificationType;
use App\Http\Requests\BaseFormRequest;

class UpdateNotificationPreferencesRequest extends BaseFormRequest
{
    protected function prepareForValidation(): void
    {
        $preferences = $this->input('preferences', []);

        foreach ($preferences as $type => $channels) {
            foreach ((array) $channels as $channel => $value) {
                $preferences[$type][$channel] = in_array($value, [true, 1, '1', 'true', 'enabled', 'on'], true);
            }
        }

        $this->merge([
            'preferences' => $preferences,
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'scope_site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'preferences' => ['required', 'array'],
        ];

        foreach (NotificationType::cases() as $type) {
            foreach (NotificationChannel::cases() as $channel) {
                $rules["preferences.{$type->value}.{$channel->value}"] = ['nullable', 'boolean'];
            }
        }

        return $rules;
    }
}
