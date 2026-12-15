<?php

namespace App\Filament\Resources\BankReconciliations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BankReconciliationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Rekonsiliasi')
                ->description('Bandingkan saldo rekening koran (statement) dengan saldo buku per akhir periode.')
                ->schema([
                    Select::make('bank_account_id')->label('Rekening Bank')->relationship('bankAccount', 'bank_name')->searchable()->preload()->required(),
                    Select::make('accounting_period_id')->label('Periode (bulan)')->relationship('period', 'month')->searchable()->preload()->required()->helperText('Bulan periode akuntansi yang direkonsiliasi.'),
                    TextInput::make('statement_balance')->label('Saldo Rekening Koran (Rp)')->numeric()->step(0.01)->required(),
                    TextInput::make('book_balance')->label('Saldo Buku (Rp)')->numeric()->step(0.01)->required(),
                ])
                ->columns(2),
        ]);
    }
}
