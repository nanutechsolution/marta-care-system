<?php

namespace Database\Factories;

use App\Models\AccountingPeriod;
use App\Models\Fund;
use App\Models\JournalEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JournalEntry>
 */
class JournalEntryFactory extends Factory
{
    protected $model = JournalEntry::class;

    public function definition(): array
    {
        return [
            'journal_number' => 'JU-'.fake()->unique()->numerify('#####'),
            'entry_date' => '2026-01-15',
            'accounting_period_id' => AccountingPeriod::factory(),
            'fund_id' => Fund::factory(),
            'status' => JournalEntry::STATUS_DRAFT,
        ];
    }
}
