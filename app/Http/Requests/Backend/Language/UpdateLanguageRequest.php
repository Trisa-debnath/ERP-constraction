<?php

namespace App\Http\Requests\Backend\Language;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateLanguageRequest extends BaseFormRequest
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
        $languageId = $this->route('language');

        return [
            'title' => 'sometimes|string|max:255',
            'name' => 'sometimes|string|max:50|unique:languages,name,' . $languageId,
            'direction' => 'sometimes|string|in:ltr,rtl',
        ];
    }
    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'The language name has already been taken.',
        ];
    }
    /**
     * Attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'Title',
            'name' => 'Name',
            'direction' => 'Direction',
        ];
    }
}
