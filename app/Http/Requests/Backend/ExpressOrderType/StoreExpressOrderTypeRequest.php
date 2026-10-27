<?php

namespace App\Http\Requests\Backend\ExpressOrderType;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreExpressOrderTypeRequest extends BaseFormRequest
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
            'name' => ['required', 'string'],
            'icon_id' => ['required', 'mimes:' . (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic'), 'max:' . (config('setting.image_max_size') ?: 2048)],
        ];
    }
    /**
     * Attributes
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'icon_id' => 'Icon ID'
        ];
    }
    /**
     * Validation message show
     */
    public function messages(): array
    {
        return [

            'name.required' => 'Name field is required',
            'icon_id.required' => 'Icon field is required',
        ];
    }
}
