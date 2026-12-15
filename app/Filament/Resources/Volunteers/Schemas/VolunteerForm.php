<?php

namespace App\Filament\Resources\Volunteers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VolunteerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Relawan')
                ->schema([
                    TextInput::make('full_name')->label('Nama Lengkap')->maxLength(255)->required(),
                    TextInput::make('phone')->label('Nomor HP')->maxLength(255)->tel()->helperText('Untuk koordinasi penugasan.'),
                    TagsInput::make('competencies')->label('Kompetensi')->helperText('Ketik lalu Enter — contoh: Kesehatan, Logistik, Dokumentasi.'),
                    Select::make('status')->label('Status')->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])->required(),
                ])
                ->columns(2),
        ]);
    }
}
