<?php

namespace App\Filament\Resources\Funds\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FundsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Kode')->searchable()->sortable(),
                TextColumn::make('name')->label('Nama Dana')->searchable()->sortable()->weight('bold'),
                TextColumn::make('restriction')->label('Pembatasan')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tanpa_pembatasan' => 'success', 'dengan_pembatasan' => 'warning', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'dengan_pembatasan' => 'heroicon-m-lock-closed', default => null
                    }),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                SelectFilter::make('restriction')->label('Pembatasan')->options(['tanpa_pembatasan' => 'Tanpa Pembatasan', 'dengan_pembatasan' => 'Dengan Pembatasan']),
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
