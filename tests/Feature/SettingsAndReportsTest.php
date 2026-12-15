<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityReport;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsAndReportsTest extends TestCase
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

    public function test_public_settings_page_access_by_role(): void
    {
        $sekretaris = $this->userWithRole('sekretaris');
        $staf = $this->userWithRole('staf_program');

        $this->actingAs($sekretaris)->get('/admin/pengaturan-publik')->assertOk();
        $this->actingAs($staf)->get('/admin/pengaturan-publik')->assertForbidden();
    }

    public function test_saved_contact_setting_appears_on_public_contact_page(): void
    {
        Setting::updateOrCreate(['key' => 'contact_email'], ['value' => ['value' => 'kantor@contoh-yayasan.test']]);

        $this->get('/kontak')->assertOk()->assertSee('kantor@contoh-yayasan.test');
    }

    public function test_activity_report_approval_fields(): void
    {
        $koordinator = $this->userWithRole('koordinator_program');
        $activity = Activity::factory()->create();

        $report = ActivityReport::create([
            'activity_id' => $activity->getKey(),
            'summary' => 'Kegiatan berjalan lancar.',
            'realization_amount' => '750000',
            'status' => 'draft',
        ]);

        $report->update([
            'status' => 'disetujui',
            'approved_by' => $koordinator->getKey(),
            'approved_at' => now(),
        ]);

        $this->assertSame('disetujui', $report->refresh()->status);
        $this->assertSame($koordinator->getKey(), $report->approved_by);
    }
}
