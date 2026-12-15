<?php

namespace App\Filament\Resources\Districts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DistrictForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Kecamatan')
                ->schema([
                    Select::make('regency_id')->label('Kabupaten')->relationship('regency', 'name')->searchable()->preload()->required(),
                    TextInput::make('name')->label('Nama Kecamatan')->maxLength(255)->required(),
                ])
                ->columns(2),
        ]);
    }
}
