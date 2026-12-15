<?php

namespace App\Filament\Resources\Documents\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DocumentVersionsRelationManager extends RelationManager
{
    protected static string $relationship = 'versions';

    protected static ?string $title = 'Versi Dokumen';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('version')->label('Nomor Versi')->numeric()->minValue(1)->required(),
            FileUpload::make('file_path')->label('Berkas Versi Baru')->disk('local')->directory('documents')->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('version')->label('Versi'),
                TextColumn::make('created_at')->label('Diunggah')->dateTime('d/m/Y H:i'),
                TextColumn::make('creator.name')->label('Oleh')->placeholder('-'),
            ])
            ->headerActions([CreateAction::make()->label('Unggah Versi Baru')])
            ->recordActions([DeleteAction::make()->label('Hapus Versi')]);
    }
}
