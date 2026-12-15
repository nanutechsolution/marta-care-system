<?php

namespace App\Filament\Resources\Galleries\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GalleryItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Foto dalam Galeri';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image_path')->label('Foto')->image()->disk('public')->directory('gallery')->required(),
            TextInput::make('caption')->label('Keterangan Foto'),
            TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')->label('Foto')->square(),
                TextColumn::make('caption')->label('Keterangan')->placeholder('-'),
                TextColumn::make('sort_order')->label('Urutan'),
            ])
            ->defaultSort('sort_order')
            ->headerActions([CreateAction::make()->label('Tambah Foto')])
            ->recordActions([EditAction::make()->label('Ubah'), DeleteAction::make()->label('Hapus')]);
    }
}
