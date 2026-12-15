<?php

namespace App\Filament\Resources\MonitoringVisits\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MonitoringVisitsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('visited_at')->label('Kunjungan')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('plan.program.name')->label('Program')->searchable()->sortable()->weight('bold'),
                TextColumn::make('village.name')->label('Desa')->sortable(),
                TextColumn::make('visitor.full_name')->label('Petugas')->sortable(),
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
