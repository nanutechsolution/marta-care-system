<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\CmsPage;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\Program;
use App\Models\ProgramCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHeaderTest extends TestCase
{
    use RefreshDatabase;

    private function setSetting(string $key, string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => ['value' => $value]]);
    }

    public function test_global_header_shows_topbar_brand_dropdowns_and_cta_from_settings(): void
    {
        $this->setSetting('contact_address', 'Tambolaka, Sumba Barat Daya');
        $this->setSetting('contact_email', 'halo@contoh.test');
        $this->setSetting('contact_phone', '+62 812-1111-2222');
        $this->setSetting('contact_hours', 'Senin - Sabtu, 08.00 - 16.00 WITA');
        $this->setSetting('org_tagline', 'Bersama Peduli, Bersama Membangun');
        $this->setSetting('social_facebook', 'https://facebook.com/contoh.yayasan');

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Tambolaka, Sumba Barat Daya')
            ->assertSee('halo@contoh.test')
            ->assertSee('+62 812-1111-2222')
            ->assertSee('Senin - Sabtu, 08.00 - 16.00 WITA')
            ->assertSee('https://facebook.com/contoh.yayasan', false)
            ->assertSee('Bersama Peduli, Bersama Membangun')
            ->assertSee('Dukung Kami')
            ->assertSee('Profil Yayasan')
            ->assertSee('data-dropdown', false)
            ->assertSee('/profil#legalitas', false)
            ->assertSee('/transparansi#laporan-keuangan', false)
            ->assertSee('/galeri', false)
            ->assertSee('data-search-toggle', false)
            ->assertSee('id="siteSearch"', false)
            ->assertSee('data-menu-close', false)
            ->assertSee('fixed inset-0 z-30', false);
    }

    public function test_active_menu_is_derived_from_current_route(): void
    {
        $this->get('/')->assertOk()->assertSee('aria-current="page"', false);

        $this->get('/berita')->assertOk()->assertSee('aria-current="page"', false);

        $this->get('/galeri')->assertOk()->assertSee('aria-current="page"', false);

        $this->get('/transparansi')->assertOk()->assertSee('aria-current="page"', false);
    }

    public function test_topbar_hides_items_without_settings(): void
    {
        // Tanpa pengaturan kontak sama sekali, topbar tidak menampilkan data karangan.
        $this->get('/')
            ->assertOk()
            ->assertDontSee('mailto:', false)
            ->assertDontSee('Senin - Sabtu', false);
    }

    public function test_public_search_finds_posts_programs_activities_and_pages(): void
    {
        $authorId = User::factory()->create()->id;
        Post::create([
            'slug' => 'cari-tenun', 'title' => 'Tenun Kodi Dipasarkan',
            'body' => '<p>isi tenun</p>', 'status' => 'published',
            'published_at' => now()->subDay(), 'author_id' => $authorId,
        ]);
        Post::create([
            'slug' => 'cari-draft', 'title' => 'Tenun Draft Rahasia',
            'body' => '<p>draft</p>', 'status' => 'draft', 'author_id' => $authorId,
        ]);

        $category = ProgramCategory::create(['name' => 'Pendidikan']);
        $program = Program::create([
            'program_category_id' => $category->id, 'code' => 'PRG-UJI-1', 'name' => 'Program Tenun Anak',
            'description' => 'deskripsi', 'status' => Program::STATUS_ACTIVE,
            'period_start' => now(), 'period_end' => now()->addMonth(),
        ]);

        Activity::create([
            'program_id' => $program->id,
            'name' => 'Kelas Tenun Warga', 'status' => 'terjadwal',
            'scheduled_at' => now()->addWeek(),
        ]);

        CmsPage::create([
            'slug' => 'halaman-tenun', 'title' => 'Tentang Tenun',
            'body' => 'halaman tenun', 'status' => 'published', 'published_at' => now()->subDay(),
        ]);

        $this->get('/cari?q=Tenun')
            ->assertOk()
            ->assertSee('Tenun Kodi Dipasarkan')
            ->assertSee('Program Tenun Anak')
            ->assertSee('Kelas Tenun Warga')
            ->assertSee('Tentang Tenun')
            ->assertSee('4 hasil')
            ->assertDontSee('Tenun Draft Rahasia');

        $this->get('/cari?q=zzztidakada123')
            ->assertOk()
            ->assertSee('Tidak ditemukan hasil');

        $this->get('/cari')
            ->assertOk()
            ->assertSee('Ketik kata kunci');
    }

    public function test_gallery_page_lists_items_and_program_category_filter_works(): void
    {
        $gallery = Gallery::create(['title' => 'Galeri Uji', 'description' => 'Deskripsi galeri uji']);
        GalleryItem::create([
            'gallery_id' => $gallery->id,
            'image_path' => 'demo/real/galeri1.jpg',
            'caption' => 'Caption galeri uji',
            'sort_order' => 1,
        ]);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Galeri Uji')
            ->assertSee('Caption galeri uji');

        $pendidikan = ProgramCategory::create(['name' => 'Pendidikan']);
        $kesehatan = ProgramCategory::create(['name' => 'Kesehatan']);
        Program::create([
            'program_category_id' => $pendidikan->id, 'code' => 'PRG-PDD', 'name' => 'Program Belajar',
            'description' => 'x', 'status' => Program::STATUS_ACTIVE,
            'period_start' => now(), 'period_end' => now()->addMonth(),
        ]);
        Program::create([
            'program_category_id' => $kesehatan->id, 'code' => 'PRG-KES', 'name' => 'Program Sehat',
            'description' => 'x', 'status' => Program::STATUS_ACTIVE,
            'period_start' => now(), 'period_end' => now()->addMonth(),
        ]);

        $this->get('/program?kategori=Pendidikan')
            ->assertOk()
            ->assertSee('Program Belajar')
            ->assertSee('Menampilkan program kategori')
            ->assertDontSee('Program Sehat');

        $this->get('/program?kategori=Pemberdayaan%20Masyarakat')
            ->assertOk()
            ->assertDontSee('Program Belajar');
    }

    public function test_profile_legalitas_section_uses_settings_or_placeholder(): void
    {
        // Cabang profil terisi aktif bila nama organisasi ada di pengaturan.
        $this->setSetting('org_name', 'Yayasan Contoh Uji');

        $this->get('/profil#legalitas')
            ->assertOk()
            ->assertSee('Legalitas Yayasan')
            ->assertSee('NEEDS CONTENT');

        $this->setSetting('org_established', 'Berdiri 2015 — sesuai akta notaris contoh.');

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Berdiri 2015 — sesuai akta notaris contoh.');
    }
}
