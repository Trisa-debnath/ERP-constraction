<?php

namespace App\Http\Requests\Backend\JuraSurgeMultiplier;

use App\Http\Requests\BaseFormRequest;

class UpdateJuraSurgeMultiplierRequest extends BaseFormRequest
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
        return [
            'name' => ['sometimes', 'numeric']
        ];
    }
    /**
     * Attributes
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name'
        ];
    }
    /**
     *Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'name.numeric' => __('Name must be a number'),
        ];
    }
}
