<?php

namespace App\Filament\Resources\Activities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('scheduled_at')->label('Jadwal')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('name')->label('Nama Kegiatan')->searchable()->sortable()->weight('bold')->description(fn ($record) => $record->program?->name),
                TextColumn::make('village.name')->label('Desa Lokasi')->sortable(),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'terjadwal' => 'info', 'berlangsung' => 'warning', 'selesai' => 'success', 'batal' => 'danger', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'selesai' => 'heroicon-m-check-circle', 'berlangsung' => 'heroicon-m-clock', default => null
                    }),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['terjadwal' => 'Terjadwal', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'batal' => 'Batal']),
                SelectFilter::make('program')->label('Program')->relationship('program', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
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
