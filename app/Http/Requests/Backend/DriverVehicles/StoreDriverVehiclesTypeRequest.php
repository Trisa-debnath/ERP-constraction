<?php

namespace App\Http\Requests\Backend\DriverVehicles;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreDriverVehiclesTypeRequest extends BaseFormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string']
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
     * validation message
     */
    public function messages(): array
    {
        return [
            'name.required' => 'This name field is required'
        ];
    }
}
