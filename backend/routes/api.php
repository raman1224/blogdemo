<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Public\BlogController as PublicBlogController;
use App\Http\Controllers\Api\Admin\BlogController as AdminBlogController;

// Public APIs
Route::prefix('v1')->group(function () {
    Route::get('/blogs', [PublicBlogController::class, 'index']);
    Route::get('/blogs/{slug}', [PublicBlogController::class, 'show']);
});

// Admin APIs (protected)
Route::prefix('v1/admin')->middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('blogs', AdminBlogController::class);
    Route::post('/blogs/{blog}/featured-image', [AdminBlogController::class, 'uploadFeaturedImage']);
    Route::post('/blogs/{blog}/translations', [AdminBlogController::class, 'addTranslation']);
});