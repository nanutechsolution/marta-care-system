<?php

namespace Tests\Feature;

use App\Models\Contribution;
use App\Models\Cooperation;
use App\Models\Donor;
use App\Models\Partner;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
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

    public function test_mitra_portal_shows_only_own_cooperations(): void
    {
        $mitra = $this->userWithRole('mitra');
        $myPartner = Partner::create(['user_id' => $mitra->getKey(), 'name' => 'Mitra Saya']);
        $otherPartner = Partner::create(['name' => 'Mitra Lain']);

        Cooperation::create(['partner_id' => $myPartner->getKey(), 'title' => 'Kerja Sama Milik Saya']);
        Cooperation::create(['partner_id' => $otherPartner->getKey(), 'title' => 'Kerja Sama Orang Lain']);

        $this->actingAs($mitra)
            ->get('/admin/mitra-portal')
            ->assertOk()
            ->assertSee('Kerja Sama Milik Saya')
            ->assertDontSee('Kerja Sama Orang Lain');
    }

    public function test_donor_portal_shows_only_own_contributions(): void
    {
        $donorUser = $this->userWithRole('donor');
        $myDonor = Donor::create(['user_id' => $donorUser->getKey(), 'name' => 'Donor Saya']);
        $otherDonor = Donor::create(['name' => 'Donor Lain']);

        Contribution::create(['donor_id' => $myDonor->getKey(), 'amount' => '250000', 'received_at' => now()]);
        Contribution::create(['donor_id' => $otherDonor->getKey(), 'amount' => '999000', 'received_at' => now(), 'notes' => 'Kontribusi Rahasia Lain']);

        $this->actingAs($donorUser)
            ->get('/admin/donor-portal')
            ->assertOk()
            ->assertSee('250.000')
            ->assertDontSee('Kontribusi Rahasia Lain');
    }

    public function test_internal_staff_cannot_access_mitra_portal(): void
    {
        $staf = $this->userWithRole('staf_program');

        $this->actingAs($staf)->get('/admin/mitra-portal')->assertForbidden();
    }
}
