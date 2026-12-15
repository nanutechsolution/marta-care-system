<?php

namespace Database\Factories;

use App\Models\Beneficiary;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Beneficiary>
 */
class BeneficiaryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'nik_encrypted' => fake()->numerify('################'),
            'birth_date' => fake()->dateTimeBetween('-60 years', '-5 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['L', 'P']),
            'village_id' => null,
            'address_detail' => fake()->address(),
            'household_size' => fake()->numberBetween(1, 8),
            'verification_status' => 'belum_terverifikasi',
        ];
    }
}
