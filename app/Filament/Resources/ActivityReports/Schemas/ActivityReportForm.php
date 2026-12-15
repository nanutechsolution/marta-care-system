<?php

namespace App\Filament\Resources\ActivityReports\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Laporan Kegiatan')
                ->description('Laporan dibuat dari kegiatan yang sudah dilaksanakan. Persetujuan dilakukan Koordinator dengan tombol Setujui pada tabel.')
                ->schema([
                    Select::make('activity_id')
                        ->label('Kegiatan')
                        ->relationship('activity', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->helperText('Satu laporan untuk satu kegiatan.'),
                    Textarea::make('summary')
                        ->label('Ringkasan Pelaksanaan')
                        ->rows(5)
                        ->helperText('Jalannya kegiatan, hasil distribusi, dan kendala di lapangan.')
                        ->columnSpanFull(),
                    TextInput::make('realization_amount')
                        ->label('Realisasi Anggaran (Rp)')
                        ->numeric()
                        ->step(0.01)
                        ->minValue(0)
                        ->default(0)
                        ->helperText('Total belanja yang benar-benar dikeluarkan untuk kegiatan ini.'),
                    Select::make('status')
                        ->label('Status')
                        ->options(['draft' => 'Draft', 'disetujui' => 'Disetujui'])
                        ->disabled()
                        ->dehydrated(false),
                ])
                ->columns(2),
        ]);
    }
}
