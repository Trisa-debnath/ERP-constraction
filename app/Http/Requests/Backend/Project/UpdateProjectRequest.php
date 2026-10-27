<?php

namespace App\Http\Requests\Backend\Project;

use App\Enums\ProjectStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $project = $this->route('project');

        return [
            'project_code' => ['required', 'string', 'max:80', 'unique:projects,project_code,'.($project->id ?? null)],
            'project_name' => ['required', 'string', 'max:220'],
            'project_description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'expected_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'actual_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'estimated_budget' => ['nullable', 'decimal:0,2', 'min:0'],
            'status' => ['required', Rule::in(ProjectStatus::values())],
            'project_manager_user_id' => ['nullable', 'exists:users,id'],
        ];
    }
}
