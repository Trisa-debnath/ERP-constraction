<?php

namespace App\Http\Requests\Backend\Documents;

use App\Enums\DigitalSignatureMode;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreDigitalSignatureRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'source_type' => ['required', 'string', 'max:80'],
            'source_id' => ['required', 'integer', 'min:1'],
            'signature_role' => ['required', 'string', 'max:100'],
            'signature_mode' => ['required', new Enum(DigitalSignatureMode::class)],
            'signer_name' => ['required', 'string', 'max:180'],
            'typed_acknowledgement' => ['nullable', 'string'],
            'signature_file' => ['nullable', 'file', 'max:4096', 'mimes:jpg,jpeg,png,pdf'],
            'drawn_signature_data' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
