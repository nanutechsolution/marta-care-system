<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityAssignment;
use App\Models\Beneficiary;
use App\Models\Employee;
use App\Models\PwaSyncRecord;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PwaSyncTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->petugas = User::factory()->create();
        $this->petugas->assignRole('petugas_lapangan');
        Sanctum::actingAs($this->petugas, ['pwa-sync']);
    }

    /**
     * @return array<string, mixed>
     */
    private function beneficiaryRecord(string $clientId, string $nik): array
    {
        return [
            'records' => [[
                'client_id' => $clientId,
                'entity_type' => 'beneficiary',
                'payload' => [
                    'full_name' => 'Maria Umbu',
                    'nik' => $nik,
                    'gender' => 'P',
                    'household_size' => 4,
                ],
            ]],
        ];
    }

    public function test_sync_is_idempotent_per_client_id(): void
    {
        $clientId = (string) Str::uuid();

        $this->postJson('/api/pwa/sync', $this->beneficiaryRecord($clientId, '3201010101800011'))
            ->assertOk()
            ->assertJsonPath('results.0.status', 'synced');

        // Kirim ulang persis (retry jaringan) — tidak boleh dobel.
        $this->postJson('/api/pwa/sync', $this->beneficiaryRecord($clientId, '3201010101800011'))
            ->assertOk()
            ->assertJsonPath('results.0.status', 'synced');

        $this->assertSame(1, Beneficiary::count());
        $this->assertSame(1, PwaSyncRecord::count());
    }

    public function test_duplicate_nik_from_another_device_is_conflict_not_duplicate(): void
    {
        $this->postJson('/api/pwa/sync', $this->beneficiaryRecord((string) Str::uuid(), '3201010101800012'))
            ->assertOk()
            ->assertJsonPath('results.0.status', 'synced');

        $this->postJson('/api/pwa/sync', $this->beneficiaryRecord((string) Str::uuid(), '3201010101800012'))
            ->assertOk()
            ->assertJsonPath('results.0.status', 'conflict');

        $this->assertSame(1, Beneficiary::count());
    }

    public function test_assignments_only_returns_mine(): void
    {
        $employee = Employee::factory()->create(['user_id' => $this->petugas->getKey()]);

        $mine = Activity::factory()->create(['name' => 'Kegiatan Saya']);
        ActivityAssignment::create(['activity_id' => $mine->getKey(), 'employee_id' => $employee->getKey()]);

        Activity::factory()->create(['name' => 'Kegiatan Orang Lain']);

        $this->getJson('/api/pwa/assignments')
            ->assertOk()
            ->assertJsonCount(1, 'assignments')
            ->assertJsonPath('assignments.0.name', 'Kegiatan Saya');
    }

    public function test_sync_requires_authentication(): void
    {
        // Tanpa Sanctum actingAs: request polos harus 401.
        $this->app['auth']->forgetGuards();

        $this->postJson('/api/pwa/sync', $this->beneficiaryRecord((string) Str::uuid(), '3201010101800013'))
            ->assertUnauthorized();
    }
}
