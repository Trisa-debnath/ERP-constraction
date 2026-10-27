<?php

namespace App\Http\Requests\Backend\BlogPost;

use App\Enums\BlogPostStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogPostRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_name'        => ['required', 'string', 'max:255'],
            'author_image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'restaurant_id'      => ['nullable', 'integer', 'exists:restaurants,id'],
            'title'              => ['required', 'string', 'max:255'],
            'content'            => ['required', 'string'],
            'read_time_minutes'  => ['nullable', 'integer', 'min:1'],
            'status'             => ['required', Rule::in(BlogPostStatus::getValues())],
            'points'             => ['nullable', 'numeric', 'min:0'],
            'thumbnail'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at'       => ['nullable', 'date'],
            'categories'         => ['nullable', 'array'],
            'categories.*'       => ['integer', 'exists:blog_categories,id'],
            'is_approved'        => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title'             => 'Title',
            'content'           => 'Content',
            'read_time_minutes' => 'Read Time (minutes)',
            'status'            => 'Status',
            'points'            => 'Points',
            'thumbnail'         => 'Thumbnail',
            'published_at'      => 'Published At',
            'categories'        => 'Categories',
        ];
    }
}
