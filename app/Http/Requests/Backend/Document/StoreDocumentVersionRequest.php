<?php

namespace App\Http\Requests\Backend\Document;

use App\Http\Requests\BaseFormRequest;

class StoreDocumentVersionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:15360'],
            'change_notes' => ['nullable', 'string'],
        ];
    }
}
