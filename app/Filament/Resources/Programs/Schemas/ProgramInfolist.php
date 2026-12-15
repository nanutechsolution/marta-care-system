<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Program')
                    ->schema([
                        TextEntry::make('code')->label('Kode Program'),
                        TextEntry::make('name')->label('Nama Program')->weight('bold'),
                        TextEntry::make('category.name')->label('Kategori'),
                        TextEntry::make('pic.full_name')->label('Penanggung Jawab')->placeholder('-'),
                        TextEntry::make('period_start')->label('Periode Mulai')->date('d/m/Y'),
                        TextEntry::make('period_end')->label('Periode Selesai')->date('d/m/Y'),
                        TextEntry::make('funding_source')->label('Sumber Pendanaan')->placeholder('-'),
                        TextEntry::make('status')->label('Status')->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'draft' => 'gray',
                                'pending' => 'warning',
                                'approved' => 'info',
                                'active' => 'success',
                                'closed' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('description')->label('Deskripsi')->placeholder('-')->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
