<?php

namespace App\Filament\Resources\Distributions\Tables;

use App\Models\Distribution;
use App\Services\Inventory\DistributionService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DistributionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('distributed_at')->label('Tanggal')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('activity.name')->label('Kegiatan')->searchable()->sortable(),
                TextColumn::make('beneficiary.full_name')->label('Penerima')->searchable()->sortable()->weight('bold'),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray', 'terverifikasi' => 'success', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'terverifikasi' => 'heroicon-m-check-circle', default => null
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['draft' => 'Draft', 'terverifikasi' => 'Terverifikasi']),
            ])
            ->recordActions([
                Action::make('verifikasi')
                    ->label('Verifikasi & Kurangi Stok')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Distribution $record): bool => $record->status === 'draft' && auth()->user()?->hasAnyRole(['super_admin', 'koordinator_program', 'staf_program']))
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi distribusi ini?')
                    ->modalDescription('Stok gudang asal akan dikurangi sesuai barang yang diserahkan. Tindakan ini tidak dapat dibalik dari distribusi.')
                    ->action(function (Distribution $record): void {
                        app(DistributionService::class)->verify(auth()->user(), $record);
                        Notification::make()->title('Distribusi terverifikasi, stok diperbarui')->success()->send();
                    }),
                EditAction::make()->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum ada data')
            ->emptyStateDescription('Data yang dibuat akan tampil di sini. Gunakan tombol Tambah untuk memulai.');
    }
}
