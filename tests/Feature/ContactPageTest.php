<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    private function setSetting(string $key, string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => ['value' => $value]]);
    }

    public function test_contact_page_shows_settings_driven_channels_map_sidebar_and_donation(): void
    {
        $this->setSetting('contact_address', 'Jl. Uji No. 1, Tambolaka');
        $this->setSetting('contact_email', 'kantor@uji.test');
        $this->setSetting('contact_phone', '+62 812-9999-8888');
        $this->setSetting('contact_hours', 'Senin - Jumat, 09.00 - 15.00 WITA');
        $this->setSetting('donation_info', 'Rekening uji resmi yayasan.');
        $this->setSetting('social_instagram', 'https://instagram.com/uji.yayasan');

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('>Kontak<', false)
            ->assertSee('Kanal Resmi Yayasan')
            ->assertSee('Jl. Uji No. 1, Tambolaka')
            ->assertSee('kantor@uji.test')
            ->assertSee('mailto:kantor@uji.test', false)
            ->assertSee('+62 812-9999-8888')
            ->assertSee('https://wa.me/6281299998888', false)
            ->assertSee('Lokasi Kami')
            ->assertSee('Jam Operasional')
            ->assertSee('Senin - Jumat, 09.00 - 15.00 WITA')
            ->assertSee('Ikuti Kami')
            ->assertSee('https://instagram.com/uji.yayasan', false)
            ->assertSee('Informasi Donasi')
            ->assertSee('Rekening uji resmi yayasan.');
    }

    public function test_contact_page_without_settings_shows_honest_placeholders_and_no_fake_links(): void
    {
        $this->get('/kontak')
            ->assertOk()
            ->assertSee('NEEDS CONTENT')
            ->assertSee('Jam operasional belum diterbitkan pengurus')
            ->assertSee('Akun media sosial resmi belum diterbitkan pengurus')
            ->assertDontSee('wa.me')
            ->assertDontSee('mailto:', false)
            ->assertDontSee('Informasi Donasi');
    }
}
