<?php

namespace App\Filament\Resources\Contributions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContributionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Kontribusi')
                ->description('Catat setiap penerimaan dari donor; hubungkan ke jurnal bila sudah dijurnalkan Bendahara.')
                ->schema([
                    Select::make('donor_id')->label('Donor')->relationship('donor', 'name')->searchable()->preload()->required(),
                    Select::make('fund_id')->label('Dana Penerima')->relationship('fund', 'name')->searchable()->preload(),
                    TextInput::make('amount')->label('Jumlah (Rp)')->numeric()->step(0.01)->required(),
                    DatePicker::make('received_at')->label('Tanggal Diterima')->native(false)->displayFormat('d/m/Y')->required(),
                    Select::make('journal_entry_id')->label('Jurnal Terkait')->relationship('journalEntry', 'journal_number')->searchable()->preload()->helperText('Kosongkan bila belum dijurnalkan.'),
                    Textarea::make('notes')->label('Catatan')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
