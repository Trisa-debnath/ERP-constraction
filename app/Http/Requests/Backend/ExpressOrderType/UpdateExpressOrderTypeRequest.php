<?php

namespace App\Http\Requests\Backend\ExpressOrderType;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateExpressOrderTypeRequest extends BaseFormRequest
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
            'name' => ['sometimes', 'string'],
            'icon_id' => ['sometimes', 'mimes:' . (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic'), 'max:' . (config('setting.image_max_size') ?: 2048)],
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
}
