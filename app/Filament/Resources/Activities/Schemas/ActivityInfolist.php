<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kegiatan')
                    ->schema([
                        TextEntry::make('name')->label('Nama Kegiatan')->weight('bold'),
                        TextEntry::make('program.name')->label('Program'),
                        TextEntry::make('scheduled_at')->label('Tanggal & Waktu')->dateTime('d/m/Y H:i'),
                        TextEntry::make('village.full_name')->label('Desa/Kelurahan Lokasi')->placeholder('-'),
                        TextEntry::make('location_note')->label('Catatan Lokasi')->placeholder('-'),
                        TextEntry::make('status')->label('Status')->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'terjadwal' => 'info',
                                'berlangsung' => 'warning',
                                'selesai' => 'success',
                                'batal' => 'danger',
                                default => 'gray',
                            }),
                    ])
                    ->columns(2),
            ]);
    }
}
