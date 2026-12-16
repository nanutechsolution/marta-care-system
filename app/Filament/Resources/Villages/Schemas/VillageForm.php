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
                    TextInput::make('latitude')->label('Lintang (Latitude)')->numeric()->step(0.0000001)->helperText('Contoh: -9.4046000 untuk Tambolaka. Dipakai pada peta sebaran.'),
                    TextInput::make('longitude')->label('Bujur (Longitude)')->numeric()->step(0.0000001)->helperText('Contoh: 119.2570000 untuk Tambolaka.'),
                ])
                ->columns(2),
        ]);
    }
}
