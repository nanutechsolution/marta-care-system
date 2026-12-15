<?php

namespace App\Filament\Resources\Beneficiaries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BeneficiariesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Nama Penerima')->searchable()->sortable()->weight('bold'),
                TextColumn::make('village.full_name')->label('Desa/Kelurahan')->sortable(),
                TextColumn::make('verification_status')->label('Verifikasi')->badge()->formatStateUsing(fn (string $state): string => match ($state) {
                    'terverifikasi' => 'Terverifikasi', 'belum_terverifikasi' => 'Belum Terverifikasi', 'ditolak' => 'Ditolak', default => $state
                })
                    ->color(fn (string $state): string => match ($state) {
                        'terverifikasi' => 'success', 'belum_terverifikasi' => 'warning', 'ditolak' => 'danger', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'terverifikasi' => 'heroicon-m-check-circle', default => null
                    }),
                TextColumn::make('household_size')->label('Anggota Keluarga')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('verification_status')->label('Status Verifikasi')->options(['terverifikasi' => 'Terverifikasi', 'belum_terverifikasi' => 'Belum Terverifikasi', 'ditolak' => 'Ditolak']),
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
