<?php

namespace Database\Factories;

use App\Models\AssistanceItem;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'assistance_item_id' => AssistanceItem::factory(),
            'warehouse_id' => Warehouse::factory(),
            'type' => StockMovement::TYPE_IN,
            'qty' => 1,
            'moved_at' => now(),
            'recorded_by' => null,
        ];
    }
}
