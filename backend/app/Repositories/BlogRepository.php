<?php

namespace App\Repositories;

use App\Models\Blog;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BlogRepository
{
    public function __construct(
        private readonly Blog $model
    ) {}

    public function getPublishedBlogs(string $locale, int $perPage = 15): LengthAwarePaginator
    {
        $cacheKey = "published_blogs_{$locale}_page_" . request()->get('page', 1);
        
        return Cache::remember($cacheKey, 3600, function () use ($locale, $perPage) {
            return $this->model
                ->with(['translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                }])
                ->published()
                ->whereHas('translations', function ($query) use ($locale) {
                    $query->where('locale', $locale);
                })
                ->orderBy('published_at', 'desc')
                ->paginate($perPage);
        });
    }

    public function findBySlug(string $slug, string $locale): ?Blog
    {
        $cacheKey = "blog_{$slug}_{$locale}";
        
        return Cache::remember($cacheKey, 3600, function () use ($slug, $locale) {
            return $this->model
                ->with(['translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                }])
                ->published()
                ->where('slug', $slug)
                ->whereHas('translations', function ($query) use ($locale) {
                    $query->where('locale', $locale);
                })
                ->first();
        });
    }

    public function create(array $data): Blog
    {
        DB::beginTransaction();
        
        try {
            $blog = $this->model->create([
                'status' => $data['status'] ?? 'draft',
                'published_at' => $data['published_at'] ?? now(),
                'featured_image' => $data['featured_image'] ?? null
            ]);

            foreach ($data['translations'] as $translation) {
                $blog->translations()->create([
                    'locale' => $translation['locale'],
                    'title' => $translation['title'],
                    'excerpt' => $translation['excerpt'] ?? null,
                    'content' => $translation['content'],
                    'meta_title' => $translation['meta_title'] ?? null,
                    'meta_description' => $translation['meta_description'] ?? null
                ]);
            }

            DB::commit();
            $this->clearCache();
            
            return $blog->load('translations');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Blog $blog, array $data): Blog
    {
        DB::beginTransaction();
        
        try {
            $blog->update([
                'status' => $data['status'] ?? $blog->status,
                'published_at' => $data['published_at'] ?? $blog->published_at,
                'featured_image' => $data['featured_image'] ?? $blog->featured_image
            ]);

            if (isset($data['translations'])) {
                foreach ($data['translations'] as $translation) {
                    $blog->translations()->updateOrCreate(
                        ['locale' => $translation['locale']],
                        [
                            'title' => $translation['title'],
                            'excerpt' => $translation['excerpt'] ?? null,
                            'content' => $translation['content'],
                            'meta_title' => $translation['meta_title'] ?? null,
                            'meta_description' => $translation['meta_description'] ?? null
                        ]
                    );
                }
            }

            DB::commit();
            $this->clearCache();
            
            return $blog->load('translations');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(Blog $blog): bool
    {
        DB::beginTransaction();
        
        try {
            $blog->translations()->delete();
            $result = $blog->delete();
            
            DB::commit();
            $this->clearCache();
            
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function clearCache(): void
    {
        Cache::tags(['blogs'])->flush();
    }
}