<?php

namespace App\Http\Requests\Backend\MarketingAutomatedScenario;

use App\Enums\AutomatedTargets;
use App\Enums\CampaignType;
use App\Enums\JobType;
use App\Enums\TriggerType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateMarketingAutomatedScenarioRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // return [
        //     'name' => 'required|string|max:255',
        //     'type' => 'required|in:' . implode(',', TriggerType::getValues()),
        //     'channel' => 'required|in:' . implode(',', CampaignType::getValues()),
        //     'target' => 'required|in:' . implode(',', AutomatedTargets::getValues()),
        //     'scenario_action' => 'nullable|string',
        //     'status' => 'nullable|boolean'
        // ];

        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:' . implode(',', TriggerType::getValues()),
            'channel' => 'required|in:' . implode(',', CampaignType::getValues()),
            'target' => 'required|in:' . implode(',', AutomatedTargets::getValues()),
            'scenario_action' => 'nullable|string',
            'status' => 'nullable|boolean',
            'is_schedule' => 'nullable|boolean',
            'schedule_date' => 'nullable|required_if:is_schedule,1|date_format:Y-m-d H:i',
            'job_type' => 'nullable|required_if:is_schedule,0|in:' . implode(',', JobType::getValues()),
            'job_time' => [
                'nullable',
                'date_format:H:i',
                Rule::requiredIf(in_array($this->job_type, [
                    JobType::Daily->value,
                    JobType::Weekly->value,
                    JobType::Monthly->value,
                    JobType::Yearly->value,
                ])),
            ],
        ];
    }

    /**
     * Get the validation attributes for the request fields.
     */
    public function attributes(): array
    {
        return [
            'name' => __('Scenario Name'),
            'type' => __('Trigger'),
            'channel' => __('Channel'),
            'target' => __('Target'),
            'scenario_action' => __('Action'),
            'status' => __('Status'),
            'is_schedule' => __('Schedule Status'),
            'schedule_date' => __('Schedule Date'),
            'job_type' => __('Dispatch Type'),
            'job_time' => __('Dispatch Time'),
        ];
    }

    /**
     * Get the custom validation messages for the request.
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Scenario name is required'),
            'name.string' => __('Scenario name must be a string'),
            'name.max' => __('Scenario name must not exceed 255 characters'),
            'type.required' => __('Trigger is required'),
            'type.in' => __('Please select a valid trigger'),
            'channel.required' => __('Channel is required'),
            'channel.in' => __('Please select a valid channel'),
            'target.required' => __('Target is required'),
            'target.in' => __('Please select a valid target'),
            'scenario_action.string' => __('Action must be valid text'),
            'status.boolean' => __('Status must be active or inactive'),
            'is_schedule.boolean' => __('Schedule must be active or inactive'),
            'schedule_date.required_if' => __('Schedule date is required'),
            'schedule_date.date_format' => __('Schedule date must be a valid date'),
            'job_type.required_if' => __('Dispatch type is required'),
            'job_type.in' => __('Please select a valid dispatch type'),
            'job_time.date_format' => __('Dispatch time must be a valid time'),
            'job_time.required_if' => __('Dispatch time is required'),
        ];
    }
}
