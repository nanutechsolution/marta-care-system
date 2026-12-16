<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RichTextRenderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_rich_html_is_rendered_but_scripts_are_stripped(): void
    {
        Post::create([
            'slug' => 'berita-rich-uji',
            'title' => 'Berita Rich Uji',
            'body' => '<p>Paragraf dengan <strong>tebal penting</strong>.</p><h2>Subjudul Uji</h2><script>alert(1)</script><ul><li>Satu poin</li></ul>',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get('/berita/berita-rich-uji')
            ->assertOk()
            ->assertSee('<strong>tebal penting</strong>', false)
            ->assertSee('<h2>Subjudul Uji</h2>', false)
            ->assertSee('<li>Satu poin</li>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_legacy_plain_text_body_still_renders_as_paragraphs(): void
    {
        Post::create([
            'slug' => 'berita-plain-uji',
            'title' => 'Berita Plain Uji',
            'body' => "Paragraf pertama teks biasa.\n\nParagraf kedua teks biasa.",
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get('/berita/berita-plain-uji')
            ->assertOk()
            ->assertSee('Paragraf pertama teks biasa.')
            ->assertSee('Paragraf kedua teks biasa.');
    }
}
