<?php

namespace App\Http\Requests\Backend\CompanyProfile;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyProfileRequest extends BaseFormRequest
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
            'company_name' => ['required', 'string', 'max:200'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'tax_number' => ['nullable', 'string', 'max:100'],
            'phone_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email:rfc', 'max:150'],
            'website' => ['nullable', 'url', 'max:200'],
            'address' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'timezone' => ['required', 'timezone'],
            'currency_code' => ['required', 'string', 'size:3'],
            'date_format' => ['nullable', Rule::in(['d M Y', 'd/m/Y', 'Y-m-d', 'm/d/Y'])],
            'document_footer' => ['nullable', 'string'],
        ];
    }
}
