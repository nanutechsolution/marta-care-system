<?php

namespace App\Filament\Resources\ActivityReports\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityReportInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Laporan Kegiatan')
                    ->schema([
                        TextEntry::make('activity.name')->label('Kegiatan')->weight('bold'),
                        TextEntry::make('activity.program.name')->label('Program'),
                        TextEntry::make('realization_amount')->label('Realisasi Anggaran')->money('IDR', locale: 'id_ID'),
                        TextEntry::make('status')->label('Status')->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'draft' => 'gray',
                                'disetujui' => 'success',
                                default => 'gray',
                            }),
                        TextEntry::make('approver.name')->label('Disetujui Oleh')->placeholder('-'),
                        TextEntry::make('approved_at')->label('Tanggal Persetujuan')->dateTime('d/m/Y H:i')->placeholder('-'),
                        TextEntry::make('summary')->label('Ringkasan Pelaksanaan')->placeholder('-')->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
