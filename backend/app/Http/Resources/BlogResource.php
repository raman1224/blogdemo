<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = $request->get('locale', app()->getLocale());
        $translation = $this->translation($locale);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'featured_image' => $this->featured_image ? asset('storage/' . $this->featured_image) : null,
            'status' => $this->status,
            'published_at' => $this->published_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            
            // Translated fields
            'title' => $translation?->title,
            'excerpt' => $translation?->excerpt,
            'content' => $translation?->content,
            
            // SEO
            'meta' => [
                'title' => $translation?->meta_title,
                'description' => $translation?->meta_description
            ],
            
            // Relationships
            'author' => [
                'id' => 1,
                'name' => 'Admin User',
                'avatar' => null
            ],
            
            // Stats
            'views' => rand(100, 1000),
            'likes' => rand(10, 100),
            'shares' => rand(5, 50),
            'read_time' => $this->calculateReadTime($translation?->content),
            
            // All translations (for admin)
            'translations' => $this->when(
                $request->user() || $request->has('include_translations'),
                TranslationResource::collection($this->translations)
            )
        ];
    }

    private function calculateReadTime(?string $content): int
    {
        if (!$content) {
            return 0;
        }
        
        $words = str_word_count(strip_tags($content));
        return max(1, ceil($words / 200)); // 200 words per minute
    }
}