<?php

namespace App\Http\Requests\Backend\ProgressReport;

class GenerateProgressReportRevisionRequest extends GenerateProgressReportRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'revision_reason' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
