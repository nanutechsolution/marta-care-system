<?php

namespace App\Filament\Resources\Divisions\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DivisionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Divisi')
                ->description('Unit kerja di lingkungan yayasan.')
                ->schema([
                    TextInput::make('name')->label('Nama Divisi')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Contoh: Program, Keuangan, Administrasi.'),
                    Textarea::make('description')->label('Keterangan')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
