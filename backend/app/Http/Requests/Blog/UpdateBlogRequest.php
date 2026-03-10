<?php

namespace App\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            
            'translations' => ['sometimes', 'array'],
            'translations.*.locale' => ['required_with:translations', Rule::in(['en', 'np'])],
            'translations.*.title' => ['required_with:translations', 'string', 'max:255'],
            'translations.*.excerpt' => ['nullable', 'string', 'max:500'],
            'translations.*.content' => ['required_with:translations', 'string'],
            'translations.*.meta_title' => ['nullable', 'string', 'max:60'],
            'translations.*.meta_description' => ['nullable', 'string', 'max:160']
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if published blogs have translations
            if ($this->status === 'published') {
                $blog = $this->route('blog');
                
                // If no new translations provided, check existing ones
                if (!$this->has('translations') && $blog->translations()->count() === 0) {
                    $validator->errors()->add(
                        'translations', 
                        'Published blogs must have at least one translation.'
                    );
                }

                // If new translations provided, validate them
                if ($this->has('translations') && empty($this->translations)) {
                    $validator->errors()->add(
                        'translations', 
                        'Published blogs must have at least one translation.'
                    );
                }
            }
        });
    }
}