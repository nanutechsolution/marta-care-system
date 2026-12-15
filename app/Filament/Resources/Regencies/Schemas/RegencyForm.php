<?php

namespace App\Filament\Resources\Regencies\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RegencyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Kabupaten/Kota')
                ->schema([
                    Select::make('province_id')->label('Provinsi')->relationship('province', 'name')->searchable()->preload()->required(),
                    TextInput::make('name')->label('Nama Kabupaten/Kota')->required()->maxLength(255),
                    TextInput::make('code')->label('Kode Kabupaten/Kota')->maxLength(10)->unique(ignoreRecord: true)->helperText('Opsional — kode wilayah resmi bila tersedia.'),
                ])
                ->columns(2),
        ]);
    }
}
