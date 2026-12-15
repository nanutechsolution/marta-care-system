<?php

namespace App\Services\Accounting;

use App\Models\Account;
use App\Models\AccountingPeriod;
use App\Models\JournalEntry;
use App\Models\User;
use App\Notifications\JournalPostedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class JournalService
{
    /**
     * Buat jurnal draft. Seluruh validasi keseimbangan & periode dilakukan
     * di service dalam transaksi — bukan di form.
     *
     * @param  array{journal_number: string, entry_date: string, accounting_period_id: int, fund_id: int, cost_center_id?: int|null, description?: string|null}  $header
     * @param  array<int, array{account_id: int, debit?: string|float, credit?: string|float}>  $lines
     */
    public function createDraft(User $actor, array $header, array $lines): JournalEntry
    {
        return DB::transaction(function () use ($actor, $header, $lines): JournalEntry {
            $period = AccountingPeriod::findOrFail($header['accounting_period_id']);
            $this->assertPeriodOpenForDate($period, Carbon::parse($header['entry_date']));

            $normalized = $this->normalizeAndValidateLines($lines);

            $entry = JournalEntry::create([
                'journal_number' => $header['journal_number'],
                'entry_date' => $header['entry_date'],
                'accounting_period_id' => $period->getKey(),
                'fund_id' => $header['fund_id'],
                'cost_center_id' => $header['cost_center_id'] ?? null,
                'description' => $header['description'] ?? null,
                'status' => JournalEntry::STATUS_DRAFT,
                'created_by' => $actor->getKey(),
            ]);

            foreach ($normalized as $line) {
                $entry->lines()->create($line);
            }

            return $entry->load('lines');
        });
    }

    public function post(User $actor, JournalEntry $entry): JournalEntry
    {
        if (! $actor->hasAnyRole(['super_admin', 'bendahara'])) {
            throw ValidationException::withMessages([
                'status' => 'Hanya Bendahara atau Super Administrator yang dapat memposting jurnal.',
            ]);
        }

        if ($entry->status !== JournalEntry::STATUS_DRAFT) {
            throw ValidationException::withMessages([
                'status' => 'Hanya jurnal draft yang dapat diposting.',
            ]);
        }

        $period = $entry->period;
        $this->assertPeriodOpenForDate($period, Carbon::parse($entry->entry_date));

        if (! $entry->isBalanced()) {
            throw ValidationException::withMessages([
                'lines' => 'Jurnal tidak seimbang: total debit harus sama dengan total kredit.',
            ]);
        }

        $entry->update([
            'status' => JournalEntry::STATUS_POSTED,
            'posted_by' => $actor->getKey(),
            'posted_at' => now(),
        ]);

        $recipients = User::role(['ketua_yayasan', 'super_admin'])
            ->whereKeyNot($actor->getKey())
            ->get();
        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new JournalPostedNotification($entry));
        }

        return $entry->refresh();
    }

    /**
     * Reversal: jurnal baru berstatus posted dengan debit/kredit tertukar,
     * mereferensikan jurnal asal. Jurnal asal tidak diubah isinya
     * (hanya statusnya ditandai reversed untuk keterlacakan).
     */
    public function reverse(User $actor, JournalEntry $entry, string $reversalDate): JournalEntry
    {
        if (! $actor->hasAnyRole(['super_admin', 'bendahara'])) {
            throw ValidationException::withMessages([
                'status' => 'Hanya Bendahara atau Super Administrator yang dapat melakukan reversal.',
            ]);
        }

        if ($entry->status !== JournalEntry::STATUS_POSTED) {
            throw ValidationException::withMessages([
                'status' => 'Hanya jurnal yang sudah diposting yang dapat di-reversal.',
            ]);
        }

        if ($entry->reversals()->exists()) {
            throw ValidationException::withMessages([
                'status' => 'Jurnal ini sudah pernah di-reversal.',
            ]);
        }

        $date = Carbon::parse($reversalDate);
        $period = AccountingPeriod::query()
            ->where('start_date', '<=', $date->toDateString())
            ->where('end_date', '>=', $date->toDateString())
            ->first();

        if (! $period) {
            throw ValidationException::withMessages([
                'entry_date' => 'Tidak ada periode akuntansi yang mencakup tanggal reversal tersebut.',
            ]);
        }

        $this->assertPeriodOpenForDate($period, $date);

        return DB::transaction(function () use ($actor, $entry, $date, $period): JournalEntry {
            $reversal = JournalEntry::create([
                'journal_number' => $entry->journal_number.'-REV',
                'entry_date' => $date->toDateString(),
                'accounting_period_id' => $period->getKey(),
                'fund_id' => $entry->fund_id,
                'cost_center_id' => $entry->cost_center_id,
                'description' => 'Reversal dari jurnal '.$entry->journal_number,
                'status' => JournalEntry::STATUS_POSTED,
                'posted_by' => $actor->getKey(),
                'posted_at' => now(),
                'reversal_of_id' => $entry->getKey(),
                'created_by' => $actor->getKey(),
            ]);

            foreach ($entry->lines as $line) {
                $reversal->lines()->create([
                    'account_id' => $line->account_id,
                    'debit' => $line->credit,
                    'credit' => $line->debit,
                ]);
            }

            $entry->update(['status' => JournalEntry::STATUS_REVERSED]);

            return $reversal->load('lines');
        });
    }

    public function closePeriod(User $actor, AccountingPeriod $period): AccountingPeriod
    {
        if (! $actor->hasAnyRole(['super_admin', 'bendahara'])) {
            throw ValidationException::withMessages([
                'is_closed' => 'Hanya Bendahara atau Super Administrator yang dapat menutup periode.',
            ]);
        }

        $period->update([
            'is_closed' => true,
            'closed_by' => $actor->getKey(),
            'closed_at' => now(),
        ]);

        return $period->refresh();
    }

    private function assertPeriodOpenForDate(AccountingPeriod $period, Carbon $date): void
    {
        if ($period->is_closed) {
            throw ValidationException::withMessages([
                'accounting_period_id' => 'Periode akuntansi sudah ditutup — posting ke periode ini ditolak.',
            ]);
        }

        if (! $period->containsDate($date)) {
            throw ValidationException::withMessages([
                'entry_date' => 'Tanggal jurnal berada di luar periode yang dipilih.',
            ]);
        }
    }

    /**
     * @param  array<int, array{account_id: int, debit?: string|float, credit?: string|float}>  $lines
     * @return array<int, array{account_id: int, debit: string, credit: string}>
     */
    private function normalizeAndValidateLines(array $lines): array
    {
        if (count($lines) < 2) {
            throw ValidationException::withMessages([
                'lines' => 'Jurnal minimal memiliki dua baris (debit dan kredit).',
            ]);
        }

        $totalDebit = '0';
        $totalCredit = '0';
        $normalized = [];

        foreach ($lines as $index => $line) {
            $debit = bcadd((string) ($line['debit'] ?? '0'), '0', 4);
            $credit = bcadd((string) ($line['credit'] ?? '0'), '0', 4);

            $hasDebit = bccomp($debit, '0', 4) > 0;
            $hasCredit = bccomp($credit, '0', 4) > 0;

            if ($hasDebit === $hasCredit) {
                throw ValidationException::withMessages([
                    "lines.{$index}" => 'Setiap baris jurnal harus memiliki nilai debit atau kredit (tidak keduanya, tidak keduanya kosong).',
                ]);
            }

            $account = Account::findOrFail($line['account_id']);

            if (! $account->is_postable || ! $account->is_active) {
                throw ValidationException::withMessages([
                    "lines.{$index}" => "Akun {$account->code} tidak dapat diposting (non-aktif atau akun induk).",
                ]);
            }

            $totalDebit = bcadd($totalDebit, $debit, 4);
            $totalCredit = bcadd($totalCredit, $credit, 4);

            $normalized[] = [
                'account_id' => $account->getKey(),
                'debit' => $debit,
                'credit' => $credit,
            ];
        }

        if (bccomp($totalDebit, $totalCredit, 4) !== 0) {
            throw ValidationException::withMessages([
                'lines' => "Jurnal tidak seimbang: total debit {$totalDebit} berbeda dengan total kredit {$totalCredit}.",
            ]);
        }

        return $normalized;
    }
}
