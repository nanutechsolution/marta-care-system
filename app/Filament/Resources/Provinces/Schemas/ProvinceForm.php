<?php

namespace App\Filament\Resources\Provinces\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProvinceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Provinsi')
                ->schema([
                    TextInput::make('name')->label('Nama Provinsi')->required()->maxLength(255),
                    TextInput::make('code')->label('Kode Provinsi')->maxLength(10)->unique(ignoreRecord: true)->helperText('Opsional — kode wilayah resmi bila tersedia.'),
                ])
                ->columns(2),
        ]);
    }
}
