<?php

namespace App\Filament\Resources\CostCenters\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CostCenterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pusat Biaya')
                ->description('Pusat biaya dapat berupa program atau divisi.')
                ->schema([
                    TextInput::make('code')->label('Kode')->maxLength(255)->unique(ignoreRecord: true)->required(),
                    TextInput::make('name')->label('Nama Pusat Biaya')->maxLength(255)->required()->helperText('Contoh: Program Kesehatan, Administrasi.'),
                ])
                ->columns(2),
        ]);
    }
}
