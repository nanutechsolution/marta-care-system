<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_shows_structure_without_fabricated_names(): void
    {
        Setting::updateOrCreate(['key' => 'org_vision'], ['value' => ['value' => 'Visi uji halaman profil.']]);
        Setting::updateOrCreate(['key' => 'org_mission'], ['value' => ['value' => "Misi satu.\nMisi dua."]]);
        Setting::updateOrCreate(['key' => 'org_history'], ['value' => ['value' => 'Yayasan dirintis warga pada tahun 2015. Kini mendampingi belasan desa.']]);

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Profil Yayasan')
            ->assertSee('Mengenal lebih dekat tentang Yayasan Marta Peduli Sumba')
            ->assertSee('Nilai-Nilai Yayasan')
            ->assertSee('Visi &amp; Misi', false)
            ->assertSee('Visi uji halaman profil.')
            ->assertSee('Struktur Organisasi')
            ->assertSee('NEEDS CONTENT')
            ->assertSee('Bersama kita bisa membawa perubahan untuk Sumba yang lebih baik.');
    }

    public function test_activities_page_and_navigation_labels(): void
    {
        $this->get('/kegiatan')->assertOk()->assertSee('Kegiatan lapangan');

        $this->get('/')
            ->assertOk()
            ->assertSee('Profil Yayasan')
            ->assertSee('Kegiatan')
            ->assertSee('Dukungan Kami');
    }
}
