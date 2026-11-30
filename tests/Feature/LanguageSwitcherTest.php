<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitcherTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_show_language_switcher_uses_per_locale_slugs(): void
    {
        $author = User::factory()->create(['password' => 'password']);
        $category = BlogCategory::create();
        $blog = Blog::create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'published_at' => now(),
        ]);
        $blog->translations()->createMany([
            [
                'locale' => 'fa',
                'slug' => 'onvan-farsi',
                'title' => 'عنوان فارسی',
                'body' => '<p>متن</p>',
            ],
            [
                'locale' => 'fr',
                'slug' => 'titre-francais',
                'title' => 'Titre français',
                'body' => '<p>Contenu</p>',
            ],
            [
                'locale' => 'en',
                'slug' => 'english-title',
                'title' => 'English title',
                'body' => '<p>Body</p>',
            ],
        ]);

        $response = $this->get('/fa/blog/onvan-farsi');

        $response->assertOk();
        $response->assertSee(route('blog.show', ['locale' => 'en', 'blog' => 'english-title']), false);
        $response->assertSee(route('blog.show', ['locale' => 'fr', 'blog' => 'titre-francais']), false);
        $response->assertDontSee(route('blog.show', ['locale' => 'en', 'blog' => 'onvan-farsi']), false);
        $response->assertDontSee(route('blog.show', ['locale' => 'fr', 'blog' => 'onvan-farsi']), false);
    }
}
