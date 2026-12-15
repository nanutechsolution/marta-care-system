<?php

namespace App\Filament\Resources\JournalEntries\Tables;

use App\Models\JournalEntry;
use App\Services\Accounting\JournalService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class JournalEntriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('entry_date')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('journal_number')->label('Nomor Jurnal')->searchable()->weight('bold'),
                TextColumn::make('fund.name')->label('Dana')->searchable(),
                TextColumn::make('description')->label('Keterangan')->limit(40)->placeholder('-'),
                TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn (string $state): string => match ($state) {
                    'draft' => 'Draft', 'posted' => 'Terposting', 'reversed' => 'Telah Direversal', default => $state
                })
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'posted' => 'success',
                        'reversed' => 'warning',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'posted' => 'heroicon-m-check-circle',
                        'draft' => 'heroicon-m-pencil-square',
                        default => null,
                    }),
            ])
            ->defaultSort('entry_date', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['draft' => 'Draft', 'posted' => 'Terposting', 'reversed' => 'Telah Direversal']),
                SelectFilter::make('fund_id')->label('Dana')->relationship('fund', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                Action::make('postingkan')
                    ->label('Postingkan')
                    ->icon('heroicon-o-lock-closed')
                    ->color('success')
                    ->visible(fn (JournalEntry $record): bool => $record->status === JournalEntry::STATUS_DRAFT && auth()->user()?->hasAnyRole(['super_admin', 'bendahara']))
                    ->requiresConfirmation()
                    ->modalHeading('Postingkan jurnal ini?')
                    ->modalDescription('Setelah diposting, jurnal tidak dapat diubah. Koreksi hanya melalui reversal.')
                    ->action(function (JournalEntry $record): void {
                        app(JournalService::class)->post(auth()->user(), $record);
                        Notification::make()->title('Jurnal terposting')->success()->send();
                    }),
                Action::make('reversal')
                    ->label('Reversal')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('warning')
                    ->visible(fn (JournalEntry $record): bool => $record->status === JournalEntry::STATUS_POSTED && auth()->user()?->hasAnyRole(['super_admin', 'bendahara']))
                    ->form([
                        DatePicker::make('entry_date')
                            ->label('Tanggal Reversal')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->default(now())
                            ->required()
                            ->helperText('Tanggal jurnal reversal pembatal.'),
                    ])
                    ->modalHeading('Buat jurnal reversal?')
                    ->modalDescription('Jurnal pembatal dengan debit/kredit terbalik akan dibuat dan langsung terposting.')
                    ->action(function (JournalEntry $record, array $data): void {
                        app(JournalService::class)->reverse(auth()->user(), $record, (string) $data['entry_date']);
                        Notification::make()->title('Reversal dibuat')->success()->send();
                    }),
                EditAction::make()->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum ada jurnal')
            ->emptyStateDescription('Jurnal draft yang dibuat akan tampil di sini sebelum diposting Bendahara.');
    }
}
