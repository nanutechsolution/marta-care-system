<?php

namespace Database\Factories;

use App\Models\Account;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Account>
 */
class AccountFactory extends Factory
{
    protected $model = Account::class;

    public function definition(): array
    {
        return [
            'code' => (string) fake()->unique()->numerify('####'),
            'name' => fake()->words(2, true),
            'type' => Account::TYPE_ASSET,
            'normal_balance' => 'debit',
            'is_postable' => true,
            'is_active' => true,
        ];
    }
}
