<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Akun Pengguna')
                ->description('Peran menentukan menu dan data yang dapat diakses pengguna. Kosongkan kata sandi saat mengubah bila tidak ingin mengganti.')
                ->schema([
                    TextInput::make('name')->label('Nama Lengkap')->required()->maxLength(255),
                    TextInput::make('email')->label('Email')->email()->required()->maxLength(255)->unique(ignoreRecord: true),
                    TextInput::make('password')
                        ->label('Kata Sandi')
                        ->password()
                        ->revealable()
                        ->maxLength(255)
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->required(fn (string $operation): bool => $operation === 'create'),
                    Select::make('roles')
                        ->label('Peran')
                        ->relationship('roles', 'name')
                        ->multiple()
                        ->preload()
                        ->helperText('Boleh lebih dari satu peran. Pengguna tanpa peran tidak dapat masuk panel.'),
                ])
                ->columns(2),
        ]);
    }
}
