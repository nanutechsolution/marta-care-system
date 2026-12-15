<?php

namespace App\Filament\Resources\Villages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VillageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Desa/Kelurahan')
                ->schema([
                    Select::make('district_id')->label('Kecamatan')->relationship('district', 'name')->searchable()->preload()->required()->helperText('Pilih kecamatan induk desa ini.'),
                    TextInput::make('name')->label('Nama Desa/Kelurahan')->maxLength(255)->required(),
                    TextInput::make('postal_code')->label('Kode Pos')->maxLength(255),
                ])
                ->columns(2),
        ]);
    }
}
