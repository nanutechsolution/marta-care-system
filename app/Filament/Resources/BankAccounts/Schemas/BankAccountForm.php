<?php

namespace App\Filament\Resources\BankAccounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BankAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Rekening Bank')
                ->description('Nomor rekening disimpan tersamar demi keamanan.')
                ->schema([
                    TextInput::make('bank_name')->label('Nama Bank')->maxLength(255)->required()->helperText('Contoh: BRI Cabang Tambolaka.'),
                    TextInput::make('account_number_masked')->label('Nomor Rekening (tersamar)')->maxLength(255)->required()->helperText('Contoh: ••••1234 — jangan isi nomor penuh.'),
                    Select::make('fund_id')->label('Dana')->relationship('fund', 'name')->searchable()->preload(),
                ])
                ->columns(2),
        ]);
    }
}
