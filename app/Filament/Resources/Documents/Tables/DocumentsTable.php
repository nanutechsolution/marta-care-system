<?php

namespace App\Filament\Resources\Documents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->sortable()->weight('bold'),
                TextColumn::make('category')->label('Kategori')->searchable()->sortable(),
                TextColumn::make('classification')->label('Klasifikasi')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'public' => 'success', 'internal' => 'info', 'confidential' => 'danger', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'confidential' => 'heroicon-m-lock-closed', 'public' => 'heroicon-m-globe-alt', default => null
                    }),
                TextColumn::make('uploader.name')->label('Pengunggah')->sortable(),
            ])
            ->filters([
                SelectFilter::make('classification')->label('Klasifikasi')->options(['public' => 'Publik', 'internal' => 'Internal', 'confidential' => 'Rahasia']),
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
