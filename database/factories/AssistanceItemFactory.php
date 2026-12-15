<?php

namespace Database\Factories;

use App\Models\AssistanceCategory;
use App\Models\AssistanceItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssistanceItem>
 */
class AssistanceItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'assistance_category_id' => AssistanceCategory::factory(),
            'code' => 'BRG-'.fake()->unique()->numerify('####'),
            'name' => fake()->words(2, true),
            'unit' => 'paket',
        ];
    }
}
