<?php

namespace App\Http\Requests\Backend\Favorite;

use App\Http\Requests\BaseFormRequest;

class UpdateFavoriteRequest extends BaseFormRequest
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
            'user_id'       => ['sometimes', 'exists:users,id'],
            'menu_id'       => ['nullable', 'exists:menus,id'],
            'restaurant_id' => ['sometimes', 'exists:restaurants,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id'       => 'User ID',
            'menu_id'       => 'Menu ID',
            'restaurant_id' => 'Restaurant ID',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.exists'       => __('User ID does not exist'),
            'menu_id.exists'       => __('Menu ID does not exist'),
            'restaurant_id.exists' => __('Restaurant ID does not exist'),
        ];
    }
}
