<?php

namespace App\Filament\Resources\Budgets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BudgetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('program.name')->label('Program')->searchable()->sortable()->weight('bold'),
                TextColumn::make('fiscal_year.year')->label('Tahun')->sortable(),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray', 'aktif' => 'success', 'ditutup' => 'danger', default => 'gray'
                    }),
                TextColumn::make('items_count')->label('Rincian')->counts('items')->badge()->color('info'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['draft' => 'Draft', 'aktif' => 'Aktif', 'ditutup' => 'Ditutup']),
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
