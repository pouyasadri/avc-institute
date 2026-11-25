<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarkdownNegotiationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that requesting markdown on the homepage returns a markdown response.
     */
    public function test_homepage_returns_markdown_when_requested(): void
    {
        $response = $this->get('/en', [
            'Accept' => 'text/markdown',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');
        $response->assertHeader('x-markdown-tokens', 'true');

        $content = $response->getContent();
        $this->assertStringContainsString('# ', $content);
        $this->assertStringContainsString('Our Core Services', $content);
        $this->assertStringContainsString('Explore French Cities', $content);
        $this->assertStringContainsString('University Guides', $content);
        $this->assertStringContainsString('Latest Immigration News', $content);
        $this->assertStringContainsString(config('seo.organization.telephone_display'), $content);
        $this->assertStringContainsString(config('seo.organization.name'), $content);
        $this->assertStringNotContainsString('+33 7 80 95 33 33', $content);
    }

    public function test_homepage_markdown_renders_blog_translations_without_error(): void
    {
        $author = User::factory()->create(['password' => 'password']);
        $category = BlogCategory::create();
        $blog = Blog::create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'published_at' => now(),
        ]);
        $blog->translations()->create([
            'locale' => 'en',
            'slug' => 'proof-of-funds-guide',
            'title' => 'Proof of Funds Guide 2026',
            'body' => '<p>Details about financial requirements for French student visas.</p>',
            'excerpt' => 'Financial requirements overview',
        ]);

        $response = $this->get('/en', [
            'Accept' => 'text/markdown',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');

        $content = $response->getContent();
        $this->assertStringContainsString('Proof of Funds Guide 2026', $content);
        $this->assertStringContainsString('proof-of-funds-guide', $content);
        $this->assertStringContainsString('Details about financial requirements', $content);
    }

    /**
     * Test that requesting HTML (default) still returns HTML.
     */
    public function test_homepage_returns_html_by_default(): void
    {
        $response = $this->get('/en');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

        $content = $response->getContent();
        $this->assertStringContainsString('<!DOCTYPE html>', $content);
    }

    /**
     * Test fallback markdown for other pages.
     */
    public function test_fallback_markdown_for_other_pages(): void
    {
        $response = $this->get('/en/blog', [
            'Accept' => 'text/markdown',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');

        $content = $response->getContent();
        $this->assertStringContainsString('# ', $content);
        // Fallback converter now extracts page content or returns a cite-aware stub.
        $this->assertStringContainsString('llms.txt', $content);
        $this->assertTrue(
            str_contains($content, 'Cite this page') || str_contains($content, 'optimized for HTML'),
            'Fallback markdown should include cite guidance or explicit stub notice'
        );
    }
}
