<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\ProgramCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesConsistencyTest extends TestCase
{
    use RefreshDatabase;

    private function makeProgram(string $categoryName, string $code, string $name): Program
    {
        $category = ProgramCategory::firstOrCreate(['name' => $categoryName]);

        return Program::create([
            'program_category_id' => $category->id,
            'code' => $code,
            'name' => $name,
            'description' => 'Deskripsi program uji.',
            'status' => Program::STATUS_ACTIVE,
            'period_start' => now(),
            'period_end' => now()->addMonth(),
        ]);
    }

    public function test_program_page_has_photo_hero_breadcrumb_and_database_category_chips(): void
    {
        $this->makeProgram('Pendidikan', 'PRG-UJI-PDD', 'Program Belajar Uji');
        $this->makeProgram('Ekonomi Keluarga', 'PRG-UJI-EKO', 'Program Ekonomi Uji');
        $this->makeProgram('Pendidikan', 'PRG-UJI-PDD2', 'Program Belajar Kedua');

        $this->get('/program')
            ->assertOk()
            ->assertSee('Program Kami')
            ->assertSee('Semua Program')
            ->assertSee('Pendidikan')
            ->assertSee('Ekonomi Keluarga')
            ->assertSee('Program Belajar Uji');

        $this->get('/program?kategori=Pendidikan')
            ->assertOk()
            ->assertSee('aria-current="true"', false)
            ->assertSee('Program Belajar Uji')
            ->assertDontSee('Program Ekonomi Uji');

        // Label menu header "Pemberdayaan Masyarakat" memetakan ke kategori Ekonomi Keluarga.
        $this->get('/program?kategori=Pemberdayaan%20Masyarakat')
            ->assertOk()
            ->assertSee('aria-current="true"', false)
            ->assertSee('Program Ekonomi Uji')
            ->assertDontSee('Program Belajar Uji');
    }

    public function test_activities_and_transparency_share_new_hero_pattern(): void
    {
        $this->get('/kegiatan')
            ->assertOk()
            ->assertSee('>Kegiatan<', false)
            ->assertSee('Jadwal &amp; Realisasi Kegiatan', false)
            ->assertSee('/galeri', false);

        $this->get('/transparansi')
            ->assertOk()
            ->assertSee('>Transparansi<', false)
            ->assertSee('Program yang sedang berjalan');
    }

    public function test_statistics_carry_count_up_hooks_with_final_values_as_fallback(): void
    {
        $this->makeProgram('Kesehatan', 'PRG-STAT-1', 'Program Statistik Uji');

        // data-count mengaktifkan count-up halus, tetapi HTML sudah berisi
        // nilai akhir sehingga angka tetap benar tanpa JS / reduced-motion.
        $this->get('/')
            ->assertOk()
            ->assertSee('Program yang lahir dari kebutuhan desa, dijalankan bersama warga.')
            ->assertSee('data-count', false);

        $this->get('/transparansi')
            ->assertOk()
            ->assertSee('>1</p>', false)
            ->assertSee('data-count', false);
    }

    public function test_unknown_public_url_renders_branded_404(): void
    {
        $this->get('/halaman-yang-pasti-tidak-ada-uji')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Kembali ke Beranda')
            ->assertSee('Mungkin yang Anda cari ada di sini');
    }
}
