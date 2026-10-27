<?php

namespace App\Http\Requests\Backend\Auth;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends BaseFormRequest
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
        $userId = auth()->id();

        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'min:8', 'max:15', Rule::unique('users', 'phone')->ignore($userId)],
            'phone_code' => ['nullable', 'string', 'max:10'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:2048'],
            'remove_profile_photo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'phone' => 'Phone',
            'phone_code' => 'Phone Code',
            'email' => 'Email',
            'profile_photo' => 'Profile Photo',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.string' => __('The name must be a string.'),
            'name.max' => __('The name must be less than 150 characters.'),
            'phone.required' => __('The phone field is required.'),
            'phone.string' => __('The phone must be a string.'),
            'phone.min' => __('The phone must be at least 8 characters.'),
            'phone.max' => __('The phone must be less than 15 characters.'),
            'phone.unique' => __('The phone has already been taken.'),
            'email.email' => __('The email must be a valid email address.'),
            'email.max' => __('The email must be less than 255 characters.'),
            'email.unique' => __('The email has already been taken.'),
            'profile_photo.image' => __('The profile photo must be an image.'),
            'profile_photo.mimes' => __('The profile photo must be a file of type: jpg, png, jpeg.'),
            'profile_photo.max' => __('The profile photo must be less than 2MB.'),
        ];
    }
}
