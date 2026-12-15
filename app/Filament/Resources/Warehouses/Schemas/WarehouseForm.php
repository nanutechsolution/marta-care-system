<?php

namespace App\Filament\Resources\Warehouses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WarehouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Gudang')
                ->schema([
                    TextInput::make('name')->label('Nama Gudang')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Contoh: Gudang Tambolaka.'),
                    Select::make('village_id')->label('Desa/Kelurahan')->relationship('village', 'full_name')->searchable()->preload(),
                    Textarea::make('address')->label('Alamat')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
