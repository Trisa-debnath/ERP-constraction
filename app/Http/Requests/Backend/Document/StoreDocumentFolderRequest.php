<?php

namespace App\Http\Requests\Backend\Document;

use App\Http\Requests\BaseFormRequest;
use App\Models\DocumentFolder;
use Illuminate\Validation\Rule;

class StoreDocumentFolderRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'parent_id' => ['nullable', 'integer', 'exists:document_folders,id'],
            'name' => [
                'required',
                'string',
                'max:220',
                Rule::unique('document_folders', 'name')
                    ->where(fn ($query) => $query
                        ->where('site_id', $this->input('site_id'))
                        ->where('parent_id', $this->input('parent_id'))
                        ->whereNull('deleted_at')),
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->filled('parent_id')) {
                return;
            }

            $siteId = (int) $this->input('site_id');
            $parent = DocumentFolder::query()->find($this->input('parent_id'));

            if (! $parent) {
                return;
            }

            if ((int) $parent->site_id !== $siteId) {
                $validator->errors()->add('parent_id', __('The selected parent folder must belong to the same site.'));
            }
        });
    }
}
