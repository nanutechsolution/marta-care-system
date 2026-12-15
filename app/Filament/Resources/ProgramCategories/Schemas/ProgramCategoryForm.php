<?php

namespace App\Filament\Resources\ProgramCategories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Kategori Program')
                ->schema([
                    TextInput::make('name')->label('Nama Kategori')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Contoh: Kesehatan, Pendidikan, Kemanusiaan.'),
                    Textarea::make('description')->label('Keterangan')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
