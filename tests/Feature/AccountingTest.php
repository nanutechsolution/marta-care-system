<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountingPeriod;
use App\Models\Fund;
use App\Models\User;
use App\Services\Accounting\AccountingReportService;
use App\Services\Accounting\JournalService;
use Database\Seeders\AccountingSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AccountingTest extends TestCase
{
    use RefreshDatabase;

    private User $bendahara;

    private User $staf;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(AccountingSeeder::class);

        $this->bendahara = User::factory()->create();
        $this->bendahara->assignRole('bendahara');

        $this->staf = User::factory()->create();
        $this->staf->assignRole('staf_program');
    }

    private function account(string $code): Account
    {
        return Account::where('code', $code)->firstOrFail();
    }

    private function januaryPeriod(): AccountingPeriod
    {
        return AccountingPeriod::where('month', 1)->firstOrFail();
    }

    private function fund(): Fund
    {
        return Fund::where('code', 'UMUM')->firstOrFail();
    }

    private function balancedLines(): array
    {
        return [
            ['account_id' => $this->account('1000')->getKey(), 'debit' => '1500000'],
            ['account_id' => $this->account('4000')->getKey(), 'credit' => '1500000'],
        ];
    }

    private function header(array $overrides = []): array
    {
        return array_merge([
            'journal_number' => 'JU-2026-001',
            'entry_date' => '2026-01-15',
            'accounting_period_id' => $this->januaryPeriod()->getKey(),
            'fund_id' => $this->fund()->getKey(),
            'description' => 'Donasi tunai uji',
        ], $overrides);
    }

    public function test_unbalanced_journal_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        app(JournalService::class)->createDraft($this->bendahara, $this->header(), [
            ['account_id' => $this->account('1000')->getKey(), 'debit' => '1000'],
            ['account_id' => $this->account('4000')->getKey(), 'credit' => '999'],
        ]);
    }

    public function test_line_with_both_debit_and_credit_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        app(JournalService::class)->createDraft($this->bendahara, $this->header(), [
            ['account_id' => $this->account('1000')->getKey(), 'debit' => '1000', 'credit' => '1000'],
            ['account_id' => $this->account('4000')->getKey(), 'credit' => '1000'],
        ]);
    }

    public function test_entry_date_outside_period_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        app(JournalService::class)->createDraft(
            $this->bendahara,
            $this->header(['entry_date' => '2026-02-10']),
            $this->balancedLines(),
        );
    }

    public function test_posting_requires_bendahara_and_balances_trial_balance(): void
    {
        $service = app(JournalService::class);
        $entry = $service->createDraft($this->bendahara, $this->header(), $this->balancedLines());

        // Staf program tidak berwenang memposting.
        try {
            $service->post($this->staf, $entry);
            $this->fail('Posting oleh staf program seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame('draft', $entry->refresh()->status);
        }

        $service->post($this->bendahara, $entry);
        $this->assertSame('posted', $entry->refresh()->status);

        $reports = app(AccountingReportService::class);
        $totals = $reports->trialBalanceTotals(now()->endOfYear());
        $this->assertSame('1500000.0000', $totals['debit']);
        $this->assertSame($totals['debit'], $totals['credit']);

        $kas = $reports->trialBalance(now()->endOfYear())
            ->firstWhere(fn (array $row): bool => $row['account']->code === '1000');
        $this->assertNotNull($kas);
        $this->assertSame('1500000.0000', $kas['balance']);
    }

    public function test_closed_period_rejects_posting(): void
    {
        $service = app(JournalService::class);
        $entry = $service->createDraft($this->bendahara, $this->header(), $this->balancedLines());

        $service->closePeriod($this->bendahara, $this->januaryPeriod());

        try {
            $service->post($this->bendahara, $entry);
            $this->fail('Posting ke periode tertutup seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame('draft', $entry->refresh()->status);
        }

        $this->expectException(ValidationException::class);
        $service->createDraft($this->bendahara, $this->header(['journal_number' => 'JU-2026-002']), $this->balancedLines());
    }

    public function test_reversal_zeroes_original_entry(): void
    {
        $service = app(JournalService::class);
        $entry = $service->createDraft($this->bendahara, $this->header(), $this->balancedLines());
        $service->post($this->bendahara, $entry);

        $reversal = $service->reverse($this->bendahara, $entry, '2026-01-20');

        $this->assertSame('posted', $reversal->status);
        $this->assertSame('reversed', $entry->refresh()->status);
        $this->assertTrue($reversal->isBalanced());

        $kas = app(AccountingReportService::class)->trialBalance(now()->endOfYear())
            ->firstWhere(fn (array $row): bool => $row['account']->code === '1000');
        $this->assertNotNull($kas);
        $this->assertSame('0.0000', $kas['balance']);
    }
}
