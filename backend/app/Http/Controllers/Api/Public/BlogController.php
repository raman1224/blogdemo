<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Repositories\BlogRepository;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly BlogRepository $blogRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'locale' => ['required', 'string', 'in:en,np'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50']
        ]);

        $locale = $request->get('locale', 'en');
        $perPage = $request->get('per_page', 15);

        $blogs = $this->blogRepository->getPublishedBlogs($locale, $perPage);

        return $this->respondWithPagination(
            BlogResource::collection($blogs),
            'Blogs retrieved successfully'
        );
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $request->validate([
            'locale' => ['required', 'string', 'in:en,np']
        ]);

        $locale = $request->get('locale', 'en');
        
        $blog = $this->blogRepository->findBySlug($slug, $locale);

        if (!$blog) {
            return $this->respondNotFound('Blog not found');
        }

        // Increment view count (in real app, do this in a queue)
        $blog->increment('views');

        return $this->respondWithSuccess(
            new BlogResource($blog),
            'Blog retrieved successfully'
        );
    }
}