<?php

namespace App\Filament\Resources\BankReconciliations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BankReconciliationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bankAccount.bank_name')->label('Bank')->searchable()->sortable()->weight('bold'),
                TextColumn::make('period.month')->label('Bulan Periode')->sortable(),
                TextColumn::make('statement_balance')->label('Saldo Koran')->money('IDR', locale: 'id_ID')->sortable(),
                TextColumn::make('book_balance')->label('Saldo Buku')->money('IDR', locale: 'id_ID')->sortable(),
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
