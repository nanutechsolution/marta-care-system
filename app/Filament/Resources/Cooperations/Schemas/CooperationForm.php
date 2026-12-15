<?php

namespace App\Filament\Resources\Cooperations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CooperationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Kerja Sama')
                ->description('')
                ->schema([
                    Select::make('partner_id')->label('Mitra')->relationship('partner', 'name')->searchable()->preload()->required(),
                    Select::make('program_id')->label('Program Terkait')->relationship('program', 'name')->searchable()->preload(),
                    TextInput::make('title')->label('Judul Kerja Sama')->maxLength(255)->required(),
                    DatePicker::make('start_date')->label('Mulai')->native(false)->displayFormat('d/m/Y'),
                    DatePicker::make('end_date')->label('Selesai')->native(false)->displayFormat('d/m/Y'),
                    Select::make('mou_document_id')->label('Dokumen MoU')->relationship('mouDocument', 'title')->searchable()->preload(),
                ])
                ->columns(2),
        ]);
    }
}
