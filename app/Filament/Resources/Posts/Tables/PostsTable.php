<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Post;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->sortable()->weight('bold'),
                TextColumn::make('category')->label('Kategori')->badge()->formatStateUsing(fn (?string $state): string => Post::CATEGORIES[$state] ?? 'Artikel')
                    ->color('gray')->sortable(),
                TextColumn::make('views_count')->label('Dibaca')->numeric()->sortable(),
                TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn (string $state): string => match ($state) {
                    'draft' => 'Draft', 'published' => 'Publis', default => $state
                })
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray', 'published' => 'success', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'published' => 'heroicon-m-check-circle', default => null
                    }),
                TextColumn::make('published_at')->label('Terbit')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('author.name')->label('Penulis')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['draft' => 'Draft', 'published' => 'Publis']),
                SelectFilter::make('category')->label('Kategori')->options(Post::CATEGORIES),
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
