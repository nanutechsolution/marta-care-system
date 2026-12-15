<?php

namespace App\Filament\Resources\Positions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PositionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Jabatan')
                ->schema([
                    Select::make('division_id')->label('Divisi')->relationship('division', 'name')->searchable()->preload()->required(),
                    TextInput::make('name')->label('Nama Jabatan')->maxLength(255)->required()->helperText('Contoh: Koordinator Program, Staf Lapangan.'),
                    TextInput::make('level')->label('Jenjang (angka)')->numeric()->helperText('Opsional — urutan jenjang dalam divisi.'),
                ])
                ->columns(2),
        ]);
    }
}
