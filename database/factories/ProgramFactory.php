<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\ProgramCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'program_category_id' => ProgramCategory::factory(),
            'code' => 'PRG-'.fake()->unique()->numerify('####'),
            'name' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'period_start' => now()->toDateString(),
            'period_end' => now()->addMonths(6)->toDateString(),
            'pic_employee_id' => null,
            'funding_source' => 'Uji',
            'status' => 'draft',
        ];
    }
}
