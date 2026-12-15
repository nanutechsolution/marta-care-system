<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null,
            'division_id' => null,
            'position_id' => null,
            'full_name' => fake()->name(),
            'employment_status' => 'aktif',
        ];
    }
}
