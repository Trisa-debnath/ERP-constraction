<?php

namespace App\Http\Requests\Backend\Document;

use App\Enums\AttachmentVisibility;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreDocumentRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'folder_id' => ['nullable', 'integer', 'exists:document_folders,id'],
            'category_id' => ['required', 'integer', 'exists:document_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'max:15360'],
            'visibility' => ['required', new Enum(AttachmentVisibility::class)],
            'change_notes' => ['nullable', 'string'],
            'is_locked' => ['nullable', 'boolean'],
        ];
    }
}
