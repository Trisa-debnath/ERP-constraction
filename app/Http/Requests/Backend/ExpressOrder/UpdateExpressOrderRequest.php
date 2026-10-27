<?php

namespace App\Http\Requests\Backend\ExpressOrder;

use App\Http\Requests\BaseFormRequest;

class UpdateExpressOrderRequest extends BaseFormRequest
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
            'total_distance' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'total_distance' => 'Total Distance (km)',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'total_distance.min' => __('Total distance must be greater than or equal to 0'),
        ];
    }
}
