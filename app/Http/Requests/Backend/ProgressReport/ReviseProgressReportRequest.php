<?php

namespace App\Http\Requests\Backend\ProgressReport;

class ReviseProgressReportRequest extends StoreProgressReportRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'revision_reason' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
