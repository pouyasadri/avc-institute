<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogShowSoftDeletedTest extends TestCase
{
    use RefreshDatabase;

    public function test_soft_deleted_blog_slug_redirects_to_index_with_error(): void
    {
        $author = User::factory()->create(['password' => 'password']);
        $category = BlogCategory::create();
        $blog = Blog::create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'published_at' => now(),
        ]);
        $blog->translations()->create([
            'locale' => 'fa',
            'slug' => 'deleted-article',
            'title' => 'مقاله حذف‌شده',
            'body' => 'متن',
        ]);

        $blog->delete();

        $response = $this->get('/fa/blog/deleted-article');

        $response->assertRedirect(route('blog.index', ['locale' => 'fa']));
        $response->assertSessionHas('error', __('messages.blog_not_found'));
    }
}
