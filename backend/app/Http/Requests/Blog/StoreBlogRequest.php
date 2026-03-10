<?php

namespace App\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add authentication logic later
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            
            // Translations
            'translations' => ['required', 'array', 'min:1'],
            'translations.*.locale' => ['required', Rule::in(['en', 'np'])],
            'translations.*.title' => ['required', 'string', 'max:255'],
            'translations.*.excerpt' => ['nullable', 'string', 'max:500'],
            'translations.*.content' => ['required', 'string'],
            'translations.*.meta_title' => ['nullable', 'string', 'max:60'],
            'translations.*.meta_description' => ['nullable', 'string', 'max:160']
        ];
    }

    public function messages(): array
    {
        return [
            'translations.required' => 'At least one translation is required.',
            'translations.min' => 'At least one translation is required.',
            'translations.*.title.required' => 'The title is required for each translation.',
            'translations.*.content.required' => 'The content is required for each translation.',
            'featured_image.image' => 'The file must be an image.',
            'featured_image.max' => 'The image size must not exceed 2MB.'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if published blogs have at least one translation
            if ($this->status === 'published') {
                $translations = $this->translations ?? [];
                if (empty($translations)) {
                    $validator->errors()->add(
                        'translations', 
                        'Published blogs must have at least one translation.'
                    );
                }
            }

            // Check for duplicate locales
            $locales = collect($this->translations)->pluck('locale')->toArray();
            if (count($locales) !== count(array_unique($locales))) {
                $validator->errors()->add(
                    'translations', 
                    'Duplicate locales are not allowed.'
                );
            }
        });
    }
}