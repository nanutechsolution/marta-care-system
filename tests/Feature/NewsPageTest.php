<?php

namespace Tests\Feature;

use App\Mail\ConfirmSubscriptionMail;
use App\Models\NewsletterSubscription;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsPageTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(array $overrides = []): Post
    {
        static $seq = 0;
        $seq++;

        return Post::create(array_merge([
            'slug' => 'berita-uji-'.$seq,
            'title' => 'Berita Uji '.$seq,
            'category' => 'kegiatan',
            'body' => '<p>Isi berita uji nomor '.$seq.' tentang kesehatan desa.</p>',
            'excerpt' => 'Ringkasan berita uji '.$seq.'.',
            'status' => 'published',
            'published_at' => now()->subDays($seq),
            'author_id' => User::factory()->create()->id,
        ], $overrides));
    }

    public function test_news_list_shows_hero_filters_popular_and_newsletter(): void
    {
        $this->makePost(['slug' => 'unggulan', 'title' => 'Berita Unggulan Terbaru', 'views_count' => 500]);
        $this->makePost(['slug' => 'kedua', 'title' => 'Berita Kedua Paling Dibaca', 'category' => 'program', 'views_count' => 300]);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita &amp; Informasi', false)
            ->assertSee('Ikuti perkembangan kegiatan dan program Yayasan Marta Peduli Sumba.')
            ->assertSee('Berita Unggulan Terbaru')
            ->assertSee('Baca Selengkapnya')
            ->assertSee('Berita Terpopuler')
            ->assertSee('500× dibaca')
            ->assertSee('Berlangganan Berita')
            ->assertSee('Semua Tahun');
    }

    public function test_category_filter_and_ajax_partial(): void
    {
        $this->makePost(['slug' => 'kat-kegiatan', 'title' => 'Judul Kegiatan Saja']);
        $this->makePost(['slug' => 'kat-program', 'title' => 'Judul Program Saja', 'category' => 'program']);

        $this->get('/berita?kategori=program')
            ->assertOk()
            ->assertSee('Judul Program Saja')
            ->assertSee('data-news-category="program"', false);

        // Respons AJAX hanya berisi hasil (tanpa sidebar/hero) untuk filter tanpa reload.
        // Sidebar Terpopuler tetap global, jadi pengecualian kategori diuji pada parsial AJAX.
        $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get('/berita?kategori=program')
            ->assertOk()
            ->assertSee('Judul Program Saja')
            ->assertDontSee('Judul Kegiatan Saja')
            ->assertDontSee('Berlangganan Berita');
    }

    public function test_search_matches_title_and_body_and_empty_state(): void
    {
        $this->makePost(['slug' => 'cari-gizi', 'title' => 'Kelas Gizi Balita', 'body' => '<p>materi stunting</p>', 'excerpt' => 'ringkasan']);
        $this->makePost(['slug' => 'cari-lain', 'title' => 'Judul Lain', 'body' => '<p>topik lain</p>', 'excerpt' => 'lain']);

        $this->get('/berita?q=stunting')
            ->assertOk()
            ->assertSee('Kelas Gizi Balita');

        $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get('/berita?q=stunting')
            ->assertOk()
            ->assertSee('Kelas Gizi Balita')
            ->assertDontSee('Judul Lain');

        $this->get('/berita?q=tidakadamatchxyz123')
            ->assertOk()
            ->assertSee('Tidak ada berita yang cocok');
    }

    public function test_year_filter_and_pagination(): void
    {
        for ($i = 1; $i <= 9; $i++) {
            $this->makePost(['published_at' => now()->subDays($i)]);
        }
        $this->makePost(['slug' => 'tahun-lalu', 'title' => 'Berita Tahun Lalu', 'published_at' => now()->subYear()->subDays(3)]);

        $this->get('/berita?tahun='.now()->subYear()->year)
            ->assertOk()
            ->assertSee('Berita Tahun Lalu');

        $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get('/berita?tahun='.now()->subYear()->year)
            ->assertOk()
            ->assertSee('Berita Tahun Lalu')
            ->assertDontSee('Berita Uji 1');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('page=2');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Berita Tahun Lalu');
    }

    public function test_draft_and_scheduled_posts_never_appear_publicly(): void
    {
        $this->makePost(['slug' => 'draft-rahasia', 'title' => 'Draft Rahasia', 'status' => 'draft', 'published_at' => null]);
        $this->makePost(['slug' => 'jadwal-mendatang', 'title' => 'Terjadwal Mendatang', 'published_at' => now()->addDays(5)]);

        $this->get('/berita')
            ->assertOk()
            ->assertDontSee('Draft Rahasia')
            ->assertDontSee('Terjadwal Mendatang');

        $this->get('/berita/draft-rahasia')->assertNotFound();
        $this->get('/berita/jadwal-mendatang')->assertNotFound();
    }

    public function test_detail_has_seo_meta_jsonld_category_and_counts_view_once_per_session(): void
    {
        $post = $this->makePost([
            'slug' => 'detail-seo',
            'title' => 'Detail dengan SEO',
            'category' => 'pengumuman',
            'seo_title' => 'Judul SEO Khusus',
            'seo_description' => 'Deskripsi SEO khusus halaman.',
            'views_count' => 10,
        ]);

        $this->get('/berita/detail-seo')
            ->assertOk()
            ->assertSee('Judul SEO Khusus')
            ->assertSee('Deskripsi SEO khusus halaman.', false)
            ->assertSee('og:type', false)
            ->assertSee('NewsArticle', false)
            ->assertSee('Pengumuman')
            ->assertSee('Kembali ke daftar berita', false);

        $this->get('/berita/detail-seo')->assertOk();

        $this->assertSame(11, $post->fresh()->views_count);
    }

    public function test_newsletter_subscribe_confirm_and_unsubscribe_flow(): void
    {
        Mail::fake();

        $this->post('/berita/langganan', ['email' => 'warga@contoh.test'])
            ->assertRedirect();

        $subscription = NewsletterSubscription::where('email', 'warga@contoh.test')->first();
        $this->assertNotNull($subscription);
        $this->assertSame(NewsletterSubscription::STATUS_PENDING, $subscription->status);
        Mail::assertSent(ConfirmSubscriptionMail::class);

        $this->get('/berita/langganan/konfirmasi/'.$subscription->token)
            ->assertRedirect('/berita');

        $subscription->refresh();
        $this->assertSame(NewsletterSubscription::STATUS_SUBSCRIBED, $subscription->status);
        $this->assertNotNull($subscription->confirmed_at);

        $this->get('/berita/langganan/berhenti/'.$subscription->token)
            ->assertRedirect('/berita');
        $this->assertSame(NewsletterSubscription::STATUS_UNSUBSCRIBED, $subscription->fresh()->status);
    }

    public function test_newsletter_honeypot_and_invalid_email_are_rejected(): void
    {
        Mail::fake();

        $this->post('/berita/langganan', ['email' => 'bot@spam.test', 'website' => 'http://spam.example'])
            ->assertRedirect();
        $this->assertDatabaseMissing('newsletter_subscriptions', ['email' => 'bot@spam.test']);

        $this->post('/berita/langganan', ['email' => 'bukan-email'])
            ->assertSessionHasErrors('email');
    }
}
