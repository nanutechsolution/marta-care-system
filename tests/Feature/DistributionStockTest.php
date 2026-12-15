<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\AssistanceItem;
use App\Models\Beneficiary;
use App\Models\Distribution;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Inventory\DistributionService;
use App\Services\Inventory\StockService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class DistributionStockTest extends TestCase
{
    use RefreshDatabase;

    private User $staf;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->staf = User::factory()->create();
        $this->staf->assignRole('staf_program');
    }

    public function test_verify_reduces_stock_once(): void
    {
        $item = AssistanceItem::factory()->create(['unit' => 'paket']);
        $warehouse = Warehouse::factory()->create();
        $stock = app(StockService::class);
        $stock->record($item, $warehouse, StockMovement::TYPE_IN, '20', now(), $this->staf);

        $distribution = Distribution::create([
            'activity_id' => Activity::factory()->create()->getKey(),
            'beneficiary_id' => Beneficiary::factory()->create()->getKey(),
            'warehouse_id' => $warehouse->getKey(),
            'distributed_at' => now(),
            'status' => 'draft',
        ]);
        $distribution->items()->create(['assistance_item_id' => $item->getKey(), 'qty' => '5']);

        app(DistributionService::class)->verify($this->staf, $distribution);

        $this->assertSame('terverifikasi', $distribution->refresh()->status);
        $this->assertSame('15.0000', $stock->balance($item, $warehouse));

        // Verifikasi kedua ditolak — stok tidak berkurang dua kali.
        $this->expectException(ValidationException::class);
        app(DistributionService::class)->verify($this->staf, $distribution->refresh());
    }

    public function test_verify_fails_when_stock_insufficient_and_keeps_draft(): void
    {
        $item = AssistanceItem::factory()->create(['unit' => 'paket']);
        $warehouse = Warehouse::factory()->create();

        $distribution = Distribution::create([
            'activity_id' => Activity::factory()->create()->getKey(),
            'beneficiary_id' => Beneficiary::factory()->create()->getKey(),
            'warehouse_id' => $warehouse->getKey(),
            'distributed_at' => now(),
            'status' => 'draft',
        ]);
        $distribution->items()->create(['assistance_item_id' => $item->getKey(), 'qty' => '3']);

        try {
            app(DistributionService::class)->verify($this->staf, $distribution);
            $this->fail('Verifikasi dengan stok nol seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame('draft', $distribution->refresh()->status);
            $this->assertSame(0, StockMovement::count());
        }
    }
}
