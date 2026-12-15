<?php

namespace App\Filament\Resources\StockMovements\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StockMovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('moved_at')->label('Tanggal')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('item.name')->label('Barang')->searchable()->sortable()->weight('bold'),
                TextColumn::make('warehouse.name')->label('Gudang')->sortable(),
                TextColumn::make('type')->label('Jenis')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'masuk' => 'success', 'keluar' => 'warning', 'penyesuaian' => 'info', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'masuk' => 'heroicon-m-arrow-down-tray', 'keluar' => 'heroicon-m-arrow-up-tray', default => null
                    }),
                TextColumn::make('qty')->label('Jumlah')->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')->label('Jenis Mutasi')->options(['masuk' => 'Barang Masuk', 'keluar' => 'Barang Keluar', 'penyesuaian' => 'Penyesuaian']),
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
