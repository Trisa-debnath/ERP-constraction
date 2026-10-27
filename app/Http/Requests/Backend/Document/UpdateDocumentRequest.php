<?php

namespace App\Http\Requests\Backend\Document;

use App\Enums\AttachmentVisibility;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateDocumentRequest extends BaseFormRequest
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
            'visibility' => ['required', new Enum(AttachmentVisibility::class)],
            'is_locked' => ['nullable', 'boolean'],
        ];
    }
}
