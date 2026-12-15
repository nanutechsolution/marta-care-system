<?php

namespace App\Filament\Resources\Provinces\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProvincesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Provinsi')->searchable()->sortable()->weight('bold'),
                TextColumn::make('code')->label('Kode')->placeholder('-'),
                TextColumn::make('regencies_count')->label('Kabupaten/Kota')->counts('regencies')->badge()->color('info'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum ada provinsi')
            ->emptyStateDescription('Tambahkan provinsi wilayah kerja yayasan.');
    }
}
