<?php

namespace App\Filament\Resources\AssistanceCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssistanceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Kategori Bantuan')
                ->schema([
                    TextInput::make('name')->label('Nama Kategori')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Contoh: Sembako, Alat Kesehatan, Perlengkapan Sekolah.'),
                    TextInput::make('unit')->label('Satuan Umum')->maxLength(255)->helperText('Contoh: paket, buah, dus.'),
                ])
                ->columns(2),
        ]);
    }
}
