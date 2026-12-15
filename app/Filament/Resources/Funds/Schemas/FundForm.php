<?php

namespace App\Filament\Resources\Funds\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FundForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Dana')
                ->description('Dana menentukan pembatasan penggunaan (ISAK 35): tanpa pembatasan atau terikat peruntukannya.')
                ->schema([
                    TextInput::make('code')->label('Kode Dana')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Contoh: UMUM, TERIKAT.'),
                    TextInput::make('name')->label('Nama Dana')->maxLength(255)->required(),
                    Select::make('restriction')->label('Pembatasan')->options(['tanpa_pembatasan' => 'Tanpa Pembatasan (bebas digunakan)', 'dengan_pembatasan' => 'Dengan Pembatasan (terikat peruntukan)'])->required(),
                    Textarea::make('description')->label('Keterangan')->rows(3),
                    Toggle::make('is_active')->label('Dana Aktif')->default(true),
                ])
                ->columns(2),
        ]);
    }
}
