<?php

namespace App\Http\Requests\Backend\Site;

use App\Enums\ProjectStatus;
use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $site = $this->route('site');

        return [
            'project_id' => ['required', 'exists:projects,id'],
            'site_code' => ['required', 'string', 'max:80', 'unique:sites,site_code,'.($site->id ?? null)],
            'site_name' => ['required', 'string', 'max:220'],
            'site_description' => ['nullable', 'string'],
            'site_address' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'start_date' => ['nullable', 'date'],
            'expected_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'actual_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'estimated_budget' => ['nullable', 'decimal:0,2', 'min:0'],
            'status' => ['required', Rule::in(ProjectStatus::values())],
            'status_remarks' => ['nullable', 'string'],
            'assigned_site_manager_user_id' => ['nullable', 'exists:users,id'],
            'is_active' => ['nullable', 'boolean'],
            'access_user_ids' => ['nullable', 'array'],
            'access_user_ids.*' => ['integer', 'exists:users,id'],
            'stores' => ['required', 'array', 'min:1'],
            'stores.*.id' => ['nullable', 'integer', 'exists:site_stores,id'],
            'stores.*.store_code' => ['required', 'string', 'max:80'],
            'stores.*.store_name' => ['required', 'string', 'max:180'],
            'stores.*.location_description' => ['nullable', 'string', 'max:500'],
            'stores.*.manager_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'stores.*.status' => ['nullable', Rule::in(RecordStatus::values())],
        ];
    }

    public function attributes(): array
    {
        return [
            'site_address' => __('Location'),
        ];
    }

    public function messages(): array
    {
        return [
            'stores.required' => __('Please add at least one store.'),
            'stores.min' => __('Please add at least one store.'),
            'stores.*.store_code.required' => __('Store code is required for each store.'),
            'stores.*.store_name.required' => __('Store name is required for each store.'),
        ];
    }
}
