<?php

namespace App\Filament\Resources\Cooperations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CooperationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('partner.name')->label('Mitra')->searchable()->sortable(),
                TextColumn::make('title')->label('Judul')->searchable()->sortable()->weight('bold'),
                TextColumn::make('program.name')->label('Program')->sortable(),
                TextColumn::make('start_date')->label('Mulai')->date('d/m/Y')->sortable(),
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
