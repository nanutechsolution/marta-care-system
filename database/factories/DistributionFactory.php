<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Beneficiary;
use App\Models\Distribution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Distribution>
 */
class DistributionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'activity_id' => Activity::factory(),
            'beneficiary_id' => Beneficiary::factory(),
            'distributed_at' => now(),
            'distributed_by' => null,
            'status' => 'draft',
        ];
    }
}
