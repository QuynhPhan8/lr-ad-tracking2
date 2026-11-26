<?php

namespace App\Modules\Cms\Requests;

use App\Modules\Cms\Enums\PostStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->item);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('posts')->ignore($this->item)],
            'excerpt' => ['nullable'],
            'content' => ['nullable'],
            'image' => ['nullable'],
            'published_at' => ['nullable'],
            'post_status' => ['nullable', Rule::enum(PostStatus::class)],
            'category_id' => ['nullable', 'numeric'],
            'category_ids' => ['nullable', 'array'],
            'tag_ids' => ['nullable', 'array'],
        ];
    }
}
