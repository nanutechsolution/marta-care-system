<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityAssignment;
use App\Models\AssistanceItem;
use App\Models\Beneficiary;
use App\Models\Employee;
use App\Models\Program;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Village;
use App\Models\Warehouse;
use App\Policies\ActivityPolicy;
use App\Policies\StockMovementPolicy;
use App\Services\Inventory\StockService;
use App\Services\Programs\ProgramApprovalService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class Phase3Test extends TestCase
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

    public function test_program_approval_workflow_enforces_authority(): void
    {
        $program = Program::factory()->create(['status' => Program::STATUS_DRAFT]);
        $service = app(ProgramApprovalService::class);

        $service->submit($program);
        $this->assertSame(Program::STATUS_PENDING, $program->refresh()->status);

        // Bendahara tidak berwenang menyetujui program.
        $bendahara = $this->userWithRole('bendahara');
        try {
            $service->approve($bendahara, $program);
            $this->fail('Persetujuan oleh bendahara seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame(Program::STATUS_PENDING, $program->refresh()->status);
        }

        $ketua = $this->userWithRole('ketua_yayasan');
        $service->approve($ketua, $program);
        $this->assertSame(Program::STATUS_APPROVED, $program->refresh()->status);

        $service->activate($program);
        $this->assertSame(Program::STATUS_ACTIVE, $program->refresh()->status);

        $service->close($program);
        $this->assertSame(Program::STATUS_CLOSED, $program->refresh()->status);
    }

    public function test_duplicate_nik_is_rejected(): void
    {
        Beneficiary::factory()->create(['nik_encrypted' => '3201010101800001']);

        $this->expectException(ValidationException::class);

        Beneficiary::factory()->create(['nik_encrypted' => '3201010101800001']);
    }

    public function test_stock_out_cannot_exceed_balance(): void
    {
        $actor = $this->userWithRole('bendahara');
        $item = AssistanceItem::factory()->create(['unit' => 'paket']);
        $warehouse = Warehouse::factory()->create();
        $service = app(StockService::class);

        $service->record($item, $warehouse, StockMovement::TYPE_IN, '10', now(), $actor);
        $this->assertSame('10.0000', $service->balance($item, $warehouse));

        try {
            $service->record($item, $warehouse, StockMovement::TYPE_OUT, '15', now(), $actor);
            $this->fail('Pengeluaran melebihi stok seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame('10.0000', $service->balance($item, $warehouse));
        }

        $service->record($item, $warehouse, StockMovement::TYPE_OUT, '4', now(), $actor);
        $this->assertSame('6.0000', $service->balance($item, $warehouse));
    }

    public function test_stock_movement_is_immutable_via_policy(): void
    {
        $admin = $this->userWithRole('super_admin');
        $movement = StockMovement::factory()->create();
        $policy = app(StockMovementPolicy::class);

        $this->assertFalse($policy->update($admin, $movement)->allowed());
        $this->assertFalse($policy->delete($admin, $movement)->allowed());
    }

    public function test_field_officer_only_views_assigned_activities(): void
    {
        $petugas = $this->userWithRole('petugas_lapangan');
        $employee = Employee::factory()->create(['user_id' => $petugas->getKey()]);

        $assigned = Activity::factory()->create();
        ActivityAssignment::create(['activity_id' => $assigned->getKey(), 'employee_id' => $employee->getKey()]);

        $other = Activity::factory()->create();

        $policy = app(ActivityPolicy::class);

        $this->assertTrue($policy->view($petugas, $assigned));
        $this->assertFalse($policy->view($petugas, $other));
    }

    public function test_village_hierarchy_factory_chain(): void
    {
        $village = Village::factory()->create();

        $this->assertNotNull($village->district->regency->province);
        $this->assertStringContainsString($village->district->name, $village->full_name);
    }
}
