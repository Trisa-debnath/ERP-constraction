<?php

namespace App\Http\Requests\Backend\ProgressReport;

use App\Enums\ProgressReportPeriodType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreProgressReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'exists:sites,id'],
            'period_type' => ['required', Rule::in(ProgressReportPeriodType::values())],
            'report_date' => ['required', 'date'],
            'period_start' => ['nullable', 'date', 'before_or_equal:period_end'],
            'period_end' => ['nullable', 'date', 'after_or_equal:period_start'],
            'supervisor_user_id' => ['nullable', 'exists:users,id'],
            'supervisor_employee_id' => ['nullable', 'exists:employees,id'],
            'work_completed' => ['nullable', 'string'],
            'work_in_progress' => ['nullable', 'string'],
            'workforce_count' => ['nullable', 'integer', 'min:0'],
            'remarks' => ['nullable', 'string'],
            'issues' => ['nullable', 'string'],
            'summary' => ['nullable', 'string'],
            'progress_percentage' => ['nullable', 'decimal:0,2', 'min:0', 'max:100'],
            'key_achievements' => ['nullable', 'string'],
            'outstanding_issues' => ['nullable', 'string'],
            'next_week_plan' => ['nullable', 'string'],
            'completion_analysis' => ['nullable', 'string'],
            'resource_utilization' => ['nullable', 'string'],
            'milestones' => ['nullable', 'string'],
            'delays' => ['nullable', 'string'],
            'risks' => ['nullable', 'string'],
            'work_items' => ['nullable', 'array'],
            'work_items.*.activity_name' => ['nullable', 'string', 'max:255'],
            'work_items.*.location_or_area' => ['nullable', 'string', 'max:255'],
            'work_items.*.planned_quantity' => ['nullable', 'decimal:0,3', 'min:0'],
            'work_items.*.completed_quantity' => ['nullable', 'decimal:0,3', 'min:0'],
            'work_items.*.unit' => ['nullable', 'string', 'max:40'],
            'work_items.*.completion_percentage' => ['nullable', 'decimal:0,2', 'min:0', 'max:100'],
            'work_items.*.remarks' => ['nullable', 'string'],
            'issue_items' => ['nullable', 'array'],
            'issue_items.*.title' => ['nullable', 'string', 'max:255'],
            'issue_items.*.location_or_area' => ['nullable', 'string', 'max:255'],
            'issue_items.*.impact_summary' => ['nullable', 'string'],
            'issue_items.*.resolution_plan' => ['nullable', 'string'],
            'issue_items.*.is_resolved' => ['nullable', 'boolean'],
            'attachment_files' => ['nullable', 'array'],
            'attachment_files.*' => ['nullable', 'file', 'max:10240'],
            'attachment_folder_id' => ['nullable', 'integer', 'exists:media_folders,id', 'required_with:attachment_files'],
            'attachment_category_id' => ['nullable', 'integer', 'exists:media_categories,id', 'required_with:attachment_files'],
            'attachment_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $periodType = $this->input('period_type');
            $periodStart = $this->input('period_start');
            $periodEnd = $this->input('period_end');
            $reportDate = $this->input('report_date');

            if (in_array($periodType, ['weekly', 'monthly'], true)) {
                if (! $this->filled('period_start')) {
                    $validator->errors()->add('period_start', __('The period start field is required for weekly and monthly reports.'));
                }

                if (! $this->filled('period_end')) {
                    $validator->errors()->add('period_end', __('The period end field is required for weekly and monthly reports.'));
                }

                if ($periodStart && $periodEnd && $reportDate) {
                    if ($reportDate < $periodStart || $reportDate > $periodEnd) {
                        $validator->errors()->add('report_date', __('The report date must fall within the selected period range.'));
                    }
                }
            }

            foreach ((array) $this->input('work_items', []) as $index => $item) {
                $plannedQuantity = $item['planned_quantity'] ?? null;
                $completedQuantity = $item['completed_quantity'] ?? null;

                if ($plannedQuantity !== null && $plannedQuantity !== ''
                    && $completedQuantity !== null && $completedQuantity !== ''
                    && (float) $completedQuantity > (float) $plannedQuantity) {
                    $validator->errors()->add(
                        "work_items.$index.completed_quantity",
                        __('Completed quantity cannot exceed planned quantity.')
                    );
                }
            }

            $files = collect($this->file('attachment_files', []))
                ->filter()
                ->values();

            if ($files->isNotEmpty()) {
                if (! $this->filled('attachment_folder_id')) {
                    $validator->errors()->add('attachment_folder_id', __('The attachment folder field is required when adding files.'));
                }

                if (! $this->filled('attachment_category_id')) {
                    $validator->errors()->add('attachment_category_id', __('The attachment category field is required when adding files.'));
                }
            }
        });
    }
}
