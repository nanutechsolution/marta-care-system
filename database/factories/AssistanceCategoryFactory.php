<?php

namespace Database\Factories;

use App\Models\AssistanceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssistanceCategory>
 */
class AssistanceCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'unit' => 'paket',
        ];
    }
}
