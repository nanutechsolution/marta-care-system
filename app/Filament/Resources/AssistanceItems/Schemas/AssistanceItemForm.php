<?php

namespace App\Filament\Resources\AssistanceItems\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssistanceItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Barang')
                ->schema([
                    Select::make('assistance_category_id')->label('Kategori')->relationship('category', 'name')->searchable()->preload()->required(),
                    TextInput::make('code')->label('Kode Barang')->maxLength(255)->unique(ignoreRecord: true)->required(),
                    TextInput::make('name')->label('Nama Barang')->maxLength(255)->required(),
                    TextInput::make('unit')->label('Satuan')->maxLength(255)->required()->helperText('Contoh: paket, kg, dus — dipakai pada pencatatan stok.'),
                ])
                ->columns(2),
        ]);
    }
}
