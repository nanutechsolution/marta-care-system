<?php

namespace App\Filament\Resources\Employees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Nama Pegawai')->searchable()->sortable()->weight('bold'),
                TextColumn::make('division.name')->label('Divisi')->searchable()->sortable(),
                TextColumn::make('position.name')->label('Jabatan')->sortable(),
                TextColumn::make('employment_status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success', 'nonaktif' => 'gray', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'aktif' => 'heroicon-m-check-circle', default => null
                    }),
            ])
            ->filters([
                SelectFilter::make('employment_status')->label('Status')->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']),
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
