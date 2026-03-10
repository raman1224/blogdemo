<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\StoreBlogRequest;
use App\Http\Requests\Blog\UpdateBlogRequest;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use App\Repositories\BlogRepository;
use App\Services\FileUploadService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly BlogRepository $blogRepository,
        private readonly FileUploadService $fileUploadService
    ) {}

    /**
     * Display a listing of the blogs (admin view)
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        
        $blogs = Blog::with('translations')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return $this->respondWithPagination(
            BlogResource::collection($blogs),
            'Blogs retrieved successfully'
        );
    }

    /**
     * Store a newly created blog
     */
    public function store(StoreBlogRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->fileUploadService->uploadImage(
                $request->file('featured_image')
            );
        }

        $blog = $this->blogRepository->create($data);

        return $this->respondWithSuccess(
            new BlogResource($blog),
            'Blog created successfully',
            201
        );
    }

    /**
     * Display the specified blog
     */
    public function show(Blog $blog): JsonResponse
    {
        $blog->load('translations');
        
        return $this->respondWithSuccess(
            new BlogResource($blog),
            'Blog retrieved successfully'
        );
    }

    /**
     * Update the specified blog
     */
    public function update(UpdateBlogRequest $request, Blog $blog): JsonResponse
    {
        $data = $request->validated();

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($blog->featured_image) {
                $this->fileUploadService->deleteImage($blog->featured_image);
            }
            
            $data['featured_image'] = $this->fileUploadService->uploadImage(
                $request->file('featured_image')
            );
        }

        $blog = $this->blogRepository->update($blog, $data);

        return $this->respondWithSuccess(
            new BlogResource($blog),
            'Blog updated successfully'
        );
    }

    /**
     * Remove the specified blog
     */
    public function destroy(Blog $blog): JsonResponse
    {
        // Delete featured image
        if ($blog->featured_image) {
            $this->fileUploadService->deleteImage($blog->featured_image);
        }

        $this->blogRepository->delete($blog);

        return $this->respondWithSuccess(
            null,
            'Blog deleted successfully'
        );
    }

    /**
     * Upload featured image for a blog
     */
    public function uploadFeaturedImage(Request $request, Blog $blog): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048']
        ]);

        // Delete old image
        if ($blog->featured_image) {
            $this->fileUploadService->deleteImage($blog->featured_image);
        }

        $path = $this->fileUploadService->uploadImage(
            $request->file('image')
        );

        $blog->update(['featured_image' => $path]);

        return $this->respondWithSuccess(
            ['featured_image' => asset('storage/' . $path)],
            'Featured image uploaded successfully'
        );
    }

    /**
     * Add translation to a blog
     */
    public function addTranslation(Request $request, Blog $blog): JsonResponse
    {
        $request->validate([
            'locale' => ['required', 'in:en,np'],
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:160']
        ]);

        // Check if translation already exists
        if ($blog->translation($request->locale)) {
            return $this->respondWithError(
                'Translation for this locale already exists',
                422
            );
        }

        $translation = $blog->translations()->create([
            'locale' => $request->locale,
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description
        ]);

        return $this->respondWithSuccess(
            $translation,
            'Translation added successfully',
            201
        );
    }
}