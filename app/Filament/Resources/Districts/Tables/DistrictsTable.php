<?php

namespace App\Filament\Resources\Districts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DistrictsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('regency.name')->label('Kabupaten')->searchable()->sortable(),
                TextColumn::make('name')->label('Nama Kecamatan')->searchable()->sortable()->weight('bold'),
                TextColumn::make('villages_count')->label('Desa/Kelurahan')->counts('villages')->badge()->color('info'),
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
