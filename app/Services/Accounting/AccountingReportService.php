<?php

namespace App\Services\Accounting;

use App\Models\Account;
use App\Models\FiscalYear;
use App\Models\JournalLine;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class AccountingReportService
{
    /**
     * Neraca saldo per akun sampai tanggal tertentu (hanya jurnal posted;
     * jurnal reversed ikut terhitung karena reversalnya adalah jurnal tersendiri).
     *
     * @return Collection<int, array{account: Account, debit: string, credit: string, balance: string}>
     */
    public function trialBalance(CarbonInterface $asOf, ?int $fundId = null): Collection
    {
        $lines = JournalLine::query()
            ->whereHas('journalEntry', function ($query) use ($asOf, $fundId): void {
                // Jurnal 'reversed' tetap dihitung: efeknya dinolkan oleh jurnal reversal tersendiri.
                $query->whereIn('status', ['posted', 'reversed'])
                    ->where('entry_date', '<=', $asOf->toDateString());

                if ($fundId !== null) {
                    $query->where('fund_id', $fundId);
                }
            })
            ->with('account')
            ->get()
            ->groupBy('account_id');

        return $lines->map(function (Collection $group): array {
            $account = $group->first()->account;
            $debit = bcadd((string) $group->sum('debit'), '0', 4);
            $credit = bcadd((string) $group->sum('credit'), '0', 4);
            $netDebit = bcsub($debit, $credit, 4);

            return [
                'account' => $account,
                'debit' => $debit,
                'credit' => $credit,
                'balance' => $account->normal_balance === 'kredit'
                    ? bcmul($netDebit, '-1', 4)
                    : $netDebit,
            ];
        })->values();
    }

    public function trialBalanceTotals(CarbonInterface $asOf, ?int $fundId = null): array
    {
        $rows = $this->trialBalance($asOf, $fundId);

        return [
            'debit' => bcadd((string) $rows->sum('debit'), '0', 4),
            'credit' => bcadd((string) $rows->sum('credit'), '0', 4),
        ];
    }

    /**
     * Laporan aktivitas ISAK 35 (satu tahun fiskal):
     * pendapatan & beban per pembatasan dana.
     *
     * @return array<string, mixed>
     */
    public function activityReport(FiscalYear $year): array
    {
        $rows = $this->trialBalance($year->end_date);

        return [
            'fiscal_year' => $year,
            'revenue_free' => $this->sumByAccountType($rows, Account::TYPE_REVENUE, 'tanpa_pembatasan'),
            'revenue_restricted' => $this->sumByAccountType($rows, Account::TYPE_REVENUE, 'dengan_pembatasan'),
            'expenses' => $this->sumByAccountType($rows, Account::TYPE_EXPENSE),
            'rows' => $rows,
        ];
    }

    /**
     * Posisi keuangan ringkas: aset, liabilitas, aset bersih per akun.
     *
     * @return array<int, array{account: Account, debit: string, credit: string, balance: string}>
     */
    public function financialPosition(CarbonInterface $asOf): Collection
    {
        return $this->trialBalance($asOf)
            ->whereIn('account.type', [Account::TYPE_ASSET, Account::TYPE_LIABILITY, Account::TYPE_NET_ASSET])
            ->values();
    }

    private function sumByAccountType(Collection $rows, string $type, ?string $restriction = null): string
    {
        $total = '0';

        foreach ($rows as $row) {
            if ($row['account']->type !== $type) {
                continue;
            }

            if ($restriction !== null) {
                $accountRestriction = $row['account']->fund?->restriction ?? $restriction;
                if ($accountRestriction !== $restriction) {
                    continue;
                }
            }

            $total = bcadd($total, $row['balance'], 4);
        }

        return $total;
    }
}
