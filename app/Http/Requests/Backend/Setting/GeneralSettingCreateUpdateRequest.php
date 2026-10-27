<?php

namespace App\Http\Requests\Backend\Setting;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class GeneralSettingCreateUpdateRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $timezone = $this->input('timezone');

        if (! is_string($timezone) || trim($timezone) === '') {
            return;
        }

        $normalizedTimezone = collect(timezone_identifiers_list())
            ->first(fn (string $identifier) => strcasecmp($identifier, trim($timezone)) === 0);

        if ($normalizedTimezone) {
            $this->merge([
                'timezone' => $normalizedTimezone,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'website_name' => ['nullable', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:200'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'phone_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp_code' => ['nullable', 'string', 'max:10'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'timezone' => ['required', 'timezone'],
            'currency_code' => ['required', 'string', 'size:3'],
            'company_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo_id' => ['nullable', 'image', 'max:2048'],
            'favicon_id' => ['nullable', 'image', 'max:2048'],
            'footer_logo_id' => ['nullable', 'image', 'max:2048'],
            'remove_company_logo' => ['nullable', 'boolean'],
            'remove_logo_id' => ['nullable', 'boolean'],
            'remove_favicon_id' => ['nullable', 'boolean'],
            'remove_footer_logo_id' => ['nullable', 'boolean'],
            'date_format' => ['nullable', Rule::in(['d M Y', 'd/m/Y', 'Y-m-d', 'm/d/Y'])],
            'document_footer' => ['nullable', 'string'],
        ];
    }
}
