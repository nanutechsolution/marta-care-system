<?php

namespace App\Filament\Resources\CmsPages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CmsPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Halaman')
                ->description('Halaman dengan status Publis tampil di website publik.')
                ->schema([
                    TextInput::make('title')->label('Judul')->maxLength(255)->required()->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Set $set) => $set('slug', Str::slug((string) $state))),
                    TextInput::make('slug')->label('Slug (URL)')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Terisi otomatis dari judul — boleh disesuaikan. Huruf kecil, angka, dan tanda hubung.'),
                    Textarea::make('body')->label('Isi Halaman')->rows(10)->helperText('Teks biasa; baris baru menjadi paragraf di website.'),
                    Select::make('status')->label('Status')->options(['draft' => 'Draft', 'published' => 'Publis'])->default('draft')->required(),
                    DateTimePicker::make('published_at')->label('Tanggal Publis')->native(false)->seconds(false)->displayFormat('d/m/Y H:i'),
                ])
                ->columns(2),
        ]);
    }
}
