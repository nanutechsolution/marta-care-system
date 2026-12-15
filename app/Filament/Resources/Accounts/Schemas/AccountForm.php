<?php

namespace App\Filament\Resources\Accounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Akun')
                ->description('Akun induk (punya turunan) tidak boleh diposting langsung.')
                ->schema([
                    TextInput::make('code')->label('Kode Akun')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Contoh: 1000, 1010, 4100.'),
                    TextInput::make('name')->label('Nama Akun')->maxLength(255)->required(),
                    Select::make('parent_id')->label('Akun Induk')->relationship('parent', 'name')->searchable()->preload(),
                    Select::make('type')->label('Golongan')->options(['aset' => 'Aset', 'liabilitas' => 'Liabilitas', 'aset_bersih' => 'Aset Bersih', 'pendapatan' => 'Pendapatan', 'beban' => 'Beban'])->required(),
                    Select::make('normal_balance')->label('Saldo Normal')->options(['debit' => 'Debit', 'kredit' => 'Kredit'])->required(),
                    Select::make('fund_id')->label('Dana Terkait')->relationship('fund', 'name')->searchable()->preload()->helperText('Isi khusus akun aset bersih terikat per dana.'),
                    Toggle::make('is_postable')->label('Boleh Diposting')->default(true)->helperText('Nonaktifkan untuk akun induk/kelompok.'),
                    Toggle::make('is_active')->label('Akun Aktif')->default(true),
                ])
                ->columns(2),
        ]);
    }
}
