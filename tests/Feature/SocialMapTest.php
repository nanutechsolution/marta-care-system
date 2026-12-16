<?php

namespace Tests\Feature;

use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Setting;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialMapTest extends TestCase
{
    use RefreshDatabase;

    private function setSetting(string $key, string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => ['value' => $value]]);
    }

    public function test_social_media_links_appear_in_footer_when_set(): void
    {
        $this->setSetting('social_instagram', 'https://instagram.com/yayasandemo');
        $this->setSetting('social_youtube', 'https://youtube.com/@yayasandemo');

        $this->get('/')
            ->assertOk()
            ->assertSee('https://instagram.com/yayasandemo')
            ->assertSee('https://youtube.com/@yayasandemo')
            ->assertSee('Instagram yayasan (tab baru)', false);
    }

    public function test_contact_page_has_openstreetmap_embed_and_google_maps_link(): void
    {
        $this->setSetting('contact_latitude', '-9.4046000');
        $this->setSetting('contact_longitude', '119.2570000');

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('openstreetmap.org/export/embed', false)
            ->assertSee('google.com/maps/search', false)
            ->assertSee('Buka di Google Maps');
    }

    public function test_home_renders_leaflet_map_with_village_coordinates(): void
    {
        $province = Province::create(['name' => 'Nusa Tenggara Timur']);
        $regency = Regency::create(['province_id' => $province->id, 'name' => 'Sumba Barat Daya']);
        $district = District::create(['regency_id' => $regency->id, 'name' => 'Kota Tambolaka']);
        Village::create([
            'district_id' => $district->id,
            'name' => 'Desa Peta Uji',
            'latitude' => '-9.4046000',
            'longitude' => '119.2570000',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="villageMap"', false)
            ->assertSee('Desa Peta Uji')
            ->assertSee('-9.4046', false);
    }
}
