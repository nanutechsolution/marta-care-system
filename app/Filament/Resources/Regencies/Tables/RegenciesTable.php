<?php

namespace App\Filament\Resources\Regencies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RegenciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('province.name')->label('Provinsi')->searchable()->sortable(),
                TextColumn::make('name')->label('Nama Kabupaten/Kota')->searchable()->sortable()->weight('bold'),
                TextColumn::make('code')->label('Kode')->placeholder('-'),
                TextColumn::make('districts_count')->label('Kecamatan')->counts('districts')->badge()->color('info'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum ada kabupaten/kota')
            ->emptyStateDescription('Tambahkan kabupaten/kota wilayah kerja yayasan.');
    }
}
