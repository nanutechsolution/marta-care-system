<?php

namespace Tests\Feature;

use App\Models\Province;
use App\Models\Regency;
use App\Models\Setting;
use App\Models\User;
use App\Policies\ProvincePolicy;
use App\Policies\UserPolicy;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEditableTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function setSetting(string $key, string $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => ['value' => $value]]);
    }

    public function test_province_and_regency_are_admin_editable(): void
    {
        $sekretaris = $this->userWithRole('sekretaris');
        $staf = $this->userWithRole('staf_program');

        $province = Province::create(['name' => 'Provinsi Uji', 'code' => '99']);
        $regency = Regency::create(['province_id' => $province->getKey(), 'name' => 'Kabupaten Uji', 'code' => '99.01']);

        $province->update(['name' => 'Provinsi Uji Baru']);
        $this->assertSame('Provinsi Uji Baru', $province->refresh()->name);
        $this->assertSame('Provinsi Uji Baru', $regency->province->name);

        $policy = app(ProvincePolicy::class);
        $this->assertTrue($policy->create($sekretaris)->allowed());
        $this->assertFalse($policy->create($staf)->allowed());

        $this->actingAs($sekretaris)->get('/admin/provinces')->assertOk();
        $this->actingAs($sekretaris)->get('/admin/regencies')->assertOk();
    }

    public function test_user_management_policy(): void
    {
        $superAdmin = $this->userWithRole('super_admin');
        $sekretaris = $this->userWithRole('sekretaris');
        $policy = app(UserPolicy::class);

        $this->assertTrue($policy->create($superAdmin)->allowed());
        $this->assertFalse($policy->create($sekretaris)->allowed());
        $this->assertTrue($policy->viewAny($sekretaris)->allowed());
        $this->assertFalse($policy->delete($superAdmin, $superAdmin)->allowed());

        $this->actingAs($superAdmin)->get('/admin/users')->assertOk();
    }

    public function test_public_profile_and_headline_come_from_settings(): void
    {
        $this->setSetting('org_name', 'Yayasan Uji Terpadu');
        $this->setSetting('org_vision', 'Visi Uji Yayasan');
        $this->setSetting('org_mission', 'Misi Uji Yayasan');
        $this->setSetting('home_headline', 'Judul Beranda Uji');

        $this->get('/profil')->assertOk()->assertSee('Visi Uji Yayasan')->assertSee('Misi Uji Yayasan');
        // Judul hero dirender per baris animasi (hero-line) — periksa kata-katanya tampil.
        $this->get('/')->assertOk()->assertSee('Judul')->assertSee('Beranda')->assertSee('Uji')->assertSee('Yayasan Uji Terpadu');
    }
}
