<?php

namespace App\Filament\Resources\Findings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FindingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('description')->label('Temuan')->searchable()->sortable()->wrap()->limit(80),
                TextColumn::make('severity')->label('Keparahan')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'rendah' => 'success', 'sedang' => 'warning', 'tinggi' => 'danger', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'tinggi' => 'heroicon-m-exclamation-triangle', default => null
                    }),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'terbuka' => 'danger', 'ditindaklanjuti' => 'warning', 'selesai' => 'success', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'selesai' => 'heroicon-m-check-circle', default => null
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['terbuka' => 'Terbuka', 'ditindaklanjuti' => 'Ditindaklanjuti', 'selesai' => 'Selesai']),
            ])
            ->recordActions([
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
