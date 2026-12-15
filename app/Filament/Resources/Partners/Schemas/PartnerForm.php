<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Mitra')
                ->description('')
                ->schema([
                    TextInput::make('name')->label('Nama Mitra')->maxLength(255)->unique(ignoreRecord: true)->required(),
                    Select::make('user_id')->label('Akun Portal Mitra')->relationship('user', 'name')->searchable()->preload()->helperText('Akun login ber-role Mitra yang dapat melihat kerja sama miliknya di portal.'),
                    Select::make('type')->label('Jenis')->options(['pemerintah' => 'Pemerintah', 'swasta' => 'Swasta', 'ormas' => 'Organisasi Masyarakat', 'perguruan_tinggi' => 'Perguruan Tinggi', 'lainnya' => 'Lainnya']),
                    TextInput::make('contact_person')->label('Narahubung')->maxLength(255),
                    TextInput::make('contact_info')->label('Kontak (email/HP)')->maxLength(255),
                    Textarea::make('description')->label('Keterangan')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
