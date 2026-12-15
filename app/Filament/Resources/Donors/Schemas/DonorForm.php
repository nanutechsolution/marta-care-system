<?php

namespace App\Filament\Resources\Donors\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DonorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Donor')
                ->description('')
                ->schema([
                    TextInput::make('name')->label('Nama Donor')->maxLength(255)->required(),
                    Select::make('user_id')->label('Akun Portal Donor')->relationship('user', 'name')->searchable()->preload()->helperText('Akun login ber-role Donor yang dapat melihat kontribusi miliknya di portal.'),
                    Select::make('type')->label('Jenis')->options(['individu' => 'Individu', 'lembaga' => 'Lembaga']),
                    TextInput::make('contact_info')->label('Kontak (email/HP)')->maxLength(255),
                ])
                ->columns(2),
        ]);
    }
}
