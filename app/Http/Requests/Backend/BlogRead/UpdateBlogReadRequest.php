<?php

namespace App\Http\Requests\Backend\BlogRead;

use App\Http\Requests\BaseFormRequest;

class UpdateBlogReadRequest extends BaseFormRequest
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
            'user_id' => ['sometimes', 'exists:users,id'],
            'article_id' => ['sometimes', 'exists:blog_articles,id'],
            'read_time' => ['sometimes', 'integer', 'min:0'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'User ID',
            'article_id' => 'Article ID',
            'read_time' => 'Read Time',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => __('User ID is required'),
            'user_id.exists' => __('User ID does not exist'),
            'article_id.required' => __('Article ID is required'),
            'article_id.exists' => __('Article ID does not exist'),
            'read_time.required' => __('Read Time is required'),
            'read_time.integer' => __('Read Time must be an integer'),
            'read_time.min' => __('Read Time must be greater than or equal to 0'),
        ];
    }
}
