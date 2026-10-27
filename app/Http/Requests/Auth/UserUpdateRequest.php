<?php

namespace App\Http\Requests\Auth;

use App\Enums\GenderType;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends BaseFormRequest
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
        $authID = auth()->id();
        return [
            'name' => 'required|string|max:150',
            'phone_code' => 'required|string|max:10',
            'phone' => [
                'required',
                'max:20',
                Rule::unique('users', 'phone')->ignore($authID),
            ],
            'email' => [
                'required',
                'email:rfc,dns',
                Rule::unique('users', 'email')->ignore($authID),
            ],
            'gender' => 'nullable|in:' . implode(',', GenderType::getValues()),
            'profile_photo' => ['nullable', 'mimes:' . (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic'), 'max:' . (config('setting.image_max_size') ?: 2048)],

        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'phone_code' => 'Phone Code',
            'phone' => 'Phone',
            'email' => 'Email',
            'profile_photo' => 'Profile Photo',
            'gender' => 'Gender',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'email.required' => __('The email field is required.'),
            'email.email' => __('The email must be a valid email address.'),
            'email.unique' => __('The email has already been taken.'),
            'phone.required' => __('The phone field is required.'),
            'phone.max' => __('The phone field must not exceed 20 characters.'),
            'phone.unique' => __('The phone has already been taken.'),
            'name.required' => __('The name field is required.'),
            'name.max' => __('The name field must not exceed 150 characters.'),
            'profile_photo.image' => __('The profile photo must be an image.'),
            'profile_photo.mimes' => __('The profile photo must be a file of type:'. (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic')),
            'profile_photo.max' => __('The profile photo must be less than'. (config('setting.image_max_size') ?: 2048)),
        ];
    }
}
