<?php

namespace App\Filament\Resources\CmsPages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CmsPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Halaman')
                ->description('Halaman dengan status Publis tampil di website publik.')
                ->schema([
                    TextInput::make('slug')->label('Slug (URL)')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Huruf kecil, angka, dan tanda hubung. Contoh: profil-yayasan'),
                    TextInput::make('title')->label('Judul')->maxLength(255)->required(),
                    Textarea::make('body')->label('Isi Halaman')->rows(10)->helperText('Teks biasa; baris baru menjadi paragraf di website.'),
                    Select::make('status')->label('Status')->options(['draft' => 'Draft', 'published' => 'Publis'])->required(),
                    DateTimePicker::make('published_at')->label('Tanggal Publis')->native(false)->seconds(false)->displayFormat('d/m/Y H:i'),
                ])
                ->columns(2),
        ]);
    }
}
