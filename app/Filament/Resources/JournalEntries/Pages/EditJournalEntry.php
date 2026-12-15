<?php

namespace App\Filament\Resources\JournalEntries\Pages;

use App\Filament\Resources\JournalEntries\JournalEntryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditJournalEntry extends EditRecord
{
    protected static string $resource = JournalEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Hapus Draft'),
        ];
    }

    /**
     * Hanya draft yang dapat diubah (Policy). Baris diganti utuh setelah
     * keseimbangan divalidasi — tidak ada edit parsial diam-diam.
     *
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $lines = $data['lines'] ?? [];
        unset($data['lines'], $data['status']);

        $totalDebit = '0';
        $totalCredit = '0';
        foreach ($lines as $line) {
            $totalDebit = bcadd($totalDebit, bcadd((string) ($line['debit'] ?? '0'), '0', 4), 4);
            $totalCredit = bcadd($totalCredit, bcadd((string) ($line['credit'] ?? '0'), '0', 4), 4);
        }

        if (bccomp($totalDebit, $totalCredit, 4) !== 0) {
            throw ValidationException::withMessages([
                'lines' => "Jurnal tidak seimbang: total debit {$totalDebit} berbeda dengan total kredit {$totalCredit}.",
            ]);
        }

        return DB::transaction(function () use ($record, $data, $lines): Model {
            $record->update($data);
            $record->lines()->delete();

            foreach ($lines as $line) {
                $record->lines()->create([
                    'account_id' => $line['account_id'],
                    'debit' => bcadd((string) ($line['debit'] ?? '0'), '0', 4),
                    'credit' => bcadd((string) ($line['credit'] ?? '0'), '0', 4),
                ]);
            }

            return $record->refresh();
        });
    }
}
