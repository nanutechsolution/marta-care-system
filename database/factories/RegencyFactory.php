<?php

namespace Database\Factories;

use App\Models\Province;
use App\Models\Regency;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Regency>
 */
class RegencyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'province_id' => Province::factory(),
            'name' => fake()->unique()->city(),
        ];
    }
}
