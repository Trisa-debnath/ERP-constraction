<?php

namespace App\Http\Requests\Backend\Document;

use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class StoreDocumentCategoryRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return $this->user() instanceof User
            && $this->user()->canManageDocumentCategories();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:80', Rule::unique('document_categories', 'code')],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }
}
