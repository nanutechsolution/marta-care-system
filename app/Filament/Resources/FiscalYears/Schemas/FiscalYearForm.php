<?php

namespace App\Filament\Resources\FiscalYears\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FiscalYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Tahun Fiskal')
                ->description('Tahun fiskal yayasan: Januari–Desember. Periode bulanan dibuat pada tab Periode.')
                ->schema([
                    TextInput::make('year')->label('Tahun')->numeric()->minValue(2000)->required(),
                    DatePicker::make('start_date')->label('Tanggal Mulai')->native(false)->displayFormat('d/m/Y')->required(),
                    DatePicker::make('end_date')->label('Tanggal Selesai')->native(false)->displayFormat('d/m/Y')->required(),
                ])
                ->columns(2),
        ]);
    }
}
