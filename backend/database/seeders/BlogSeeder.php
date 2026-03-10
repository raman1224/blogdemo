<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // English Blogs
        $blog1 = Blog::create([
            'slug' => 'getting-started-with-laravel',
            'featured_image' => 'blogs/laravel-getting-started.jpg',
            'status' => 'published',
            'published_at' => now()->subDays(5)
        ]);

        BlogTranslation::create([
            'blog_id' => $blog1->id,
            'locale' => 'en',
            'title' => 'Getting Started with Laravel: A Comprehensive Guide',
            'excerpt' => 'Learn the fundamentals of Laravel, the most popular PHP framework, and start building powerful web applications.',
            'content' => '<h2>Introduction to Laravel</h2><p>Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable, creative experience to be truly fulfilling. Laravel attempts to take the pain out of development by easing common tasks used in most web projects.</p><h2>Key Features</h2><ul><li>Simple, fast routing engine</li><li>Powerful dependency injection container</li><li>Multiple back-end for session and cache storage</li><li>Expressive, intuitive database ORM</li><li>Database agnostic schema migrations</li><li>Robust background job processing</li><li>Real-time event broadcasting</li></ul><p>Laravel is accessible, yet powerful, providing tools needed for large, robust applications.</p>',
            'meta_title' => 'Getting Started with Laravel - Complete Guide',
            'meta_description' => 'Learn Laravel from scratch with this comprehensive guide. Covers routing, controllers, Eloquent, Blade templates, and more.'
        ]);

        BlogTranslation::create([
            'blog_id' => $blog1->id,
            'locale' => 'np',
            'title' => 'लारभेल सुरु गर्दै: एक व्यापक गाइड',
            'excerpt' => 'लारभेल, सबैभन्दा लोकप्रिय PHP फ्रेमवर्कको मूलभूत कुराहरू सिक्नुहोस् र शक्तिशाली वेब अनुप्रयोगहरू निर्माण गर्न सुरु गर्नुहोस्।',
            'content' => '<h2>लारभेलको परिचय</h2><p>लारभेल एक वेब अनुप्रयोग फ्रेमवर्क हो जसमा अभिव्यक्त, सुरुचिपूर्ण सिन्ट्याक्स छ। हामी विश्वास गर्छौं कि विकास एक रमाइलो, रचनात्मक अनुभव हुनुपर्छ। लारभेलले धेरै वेब परियोजनाहरूमा प्रयोग हुने सामान्य कार्यहरूलाई सजिलो बनाएर विकासको पीडा कम गर्न प्रयास गर्दछ।</p>',
            'meta_title' => 'लारभेल सुरु गर्दै - पूर्ण गाइड',
            'meta_description' => 'यस व्यापक गाइडको साथ लारभेल सुरु देखि सिक्नुहोस्।'
        ]);

        // More blogs...
        for ($i = 2; $i <= 20; $i++) {
            $blog = Blog::create([
                'slug' => "blog-post-{$i}",
                'featured_image' => $i % 3 === 0 ? "blogs/featured-{$i}.jpg" : null,
                'status' => $i % 4 === 0 ? 'draft' : 'published',
                'published_at' => now()->subDays($i)
            ]);

            BlogTranslation::create([
                'blog_id' => $blog->id,
                'locale' => 'en',
                'title' => "Blog Post {$i}: " . fake()->sentence(6),
                'excerpt' => fake()->paragraph(2),
                'content' => '<p>' . implode('</p><p>', fake()->paragraphs(5)) . '</p>',
                'meta_title' => fake()->sentence(8),
                'meta_description' => fake()->sentence(15)
            ]);

            if ($i % 2 === 0) {
                BlogTranslation::create([
                    'blog_id' => $blog->id,
                    'locale' => 'np',
                    'title' => "ब्लग पोस्ट {$i}: " . fake()->sentence(6),
                    'excerpt' => fake()->paragraph(2),
                    'content' => '<p>' . implode('</p><p>', fake()->paragraphs(5)) . '</p>'
                ]);
            }
        }
    }
}