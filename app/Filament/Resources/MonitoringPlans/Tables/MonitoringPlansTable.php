<?php

namespace App\Filament\Resources\MonitoringPlans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MonitoringPlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('scheduled_at')->label('Jadwal')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('program.name')->label('Program')->searchable()->sortable()->weight('bold'),
                TextColumn::make('assignee.full_name')->label('Petugas')->sortable(),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'terjadwal' => 'info', 'selesai' => 'success', 'batal' => 'danger', default => 'gray'
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['terjadwal' => 'Terjadwal', 'selesai' => 'Selesai', 'batal' => 'Batal']),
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
