<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Galeri')
                ->description('')
                ->schema([
                    TextInput::make('title')->label('Judul Galeri')->maxLength(255)->required(),
                    Textarea::make('description')->label('Keterangan')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
