<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'name' => fake()->sentence(3),
            'scheduled_at' => now()->addWeek(),
            'village_id' => null,
            'location_note' => null,
            'status' => 'terjadwal',
        ];
    }
}
