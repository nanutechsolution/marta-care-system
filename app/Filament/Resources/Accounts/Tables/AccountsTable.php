<?php

namespace App\Filament\Resources\Accounts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Kode')->searchable()->sortable()->weight('bold'),
                TextColumn::make('name')->label('Nama Akun')->searchable()->sortable(),
                TextColumn::make('type')->label('Golongan')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aset' => 'info', 'liabilitas' => 'warning', 'aset_bersih' => 'success', 'pendapatan' => 'success', 'beban' => 'danger', default => 'gray'
                    }),
                TextColumn::make('normal_balance')->label('Saldo Normal')->sortable(),
                IconColumn::make('is_postable')->label('Diposting')->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')->label('Golongan')->options(['aset' => 'Aset', 'liabilitas' => 'Liabilitas', 'aset_bersih' => 'Aset Bersih', 'pendapatan' => 'Pendapatan', 'beban' => 'Beban']),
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
