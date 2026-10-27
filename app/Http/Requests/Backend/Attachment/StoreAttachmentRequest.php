<?php

namespace App\Http\Requests\Backend\Attachment;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file'            => ['nullable', 'file', 'max:10240'],
            'files'           => ['nullable', 'array'],
            'files.*'         => ['nullable', 'file', 'max:10240'],
            'site_id'         => ['required', 'integer', 'exists:sites,id'],
            'category_id'     => ['required', 'integer', 'exists:media_categories,id'],
            'folder_id'       => ['nullable', 'integer', 'exists:media_folders,id'],
            'purpose'         => ['required', 'string', 'max:120'],
            'notes'           => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $files = collect($this->file('files', []))->filter()->values();
            $singleFile = $this->file('file');

            if (! $singleFile && $files->isEmpty()) {
                $validator->errors()->add('file', __('Please select at least one attachment file.'));
            }

            if ($this->routeIs('admin.progress-reports.attachments.store') && ($singleFile || $files->isNotEmpty()) && ! $this->filled('folder_id')) {
                $validator->errors()->add('folder_id', __('The folder field is required for progress report attachments.'));
            }
        });
    }
}
