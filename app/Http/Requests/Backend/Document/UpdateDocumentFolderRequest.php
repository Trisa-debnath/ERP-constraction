<?php

namespace App\Http\Requests\Backend\Document;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateDocumentFolderRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $folder = $this->route('folder');

        return [
            'name' => [
                'required',
                'string',
                'max:220',
                Rule::unique('document_folders', 'name')
                    ->ignore($folder?->id)
                    ->where(fn ($query) => $query
                        ->where('site_id', $folder?->site_id)
                        ->where('parent_id', $folder?->parent_id)
                        ->whereNull('deleted_at')),
            ],
        ];
    }
}
