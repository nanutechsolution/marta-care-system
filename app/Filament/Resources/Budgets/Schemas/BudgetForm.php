<?php

namespace App\Filament\Resources\Budgets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BudgetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Anggaran')
                ->description('Satu anggaran per program per tahun fiskal. Isi rincian per akun pada tab Rincian Anggaran.')
                ->schema([
                    Select::make('program_id')->label('Program')->relationship('program', 'name')->searchable()->preload()->required(),
                    Select::make('fiscal_year_id')->label('Tahun Fiskal')->relationship('fiscalYear', 'year')->searchable()->preload()->required(),
                    TextInput::make('name')->label('Nama Anggaran')->maxLength(255),
                    Select::make('status')->label('Status')->options(['draft' => 'Draft', 'aktif' => 'Aktif', 'ditutup' => 'Ditutup'])->required(),
                ])
                ->columns(2),
        ]);
    }
}
