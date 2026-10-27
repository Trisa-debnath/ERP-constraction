<?php

namespace App\Http\Requests\Backend\MarketingPackage;

use App\Http\Requests\BaseFormRequest;

class SponsoredMenuAddRequest extends BaseFormRequest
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
     */
    public function rules(): array
    {
        return [
            'menu_id' => 'required|array|min:1',
            'menu_id.*' => 'required|distinct|exists:menus,id',
        ];
    }
}
