<?php

namespace Database\Factories;

use App\Models\Budget;
use App\Models\FiscalYear;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Budget>
 */
class BudgetFactory extends Factory
{
    protected $model = Budget::class;

    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'fiscal_year_id' => FiscalYear::factory(),
            'status' => 'draft',
        ];
    }
}
