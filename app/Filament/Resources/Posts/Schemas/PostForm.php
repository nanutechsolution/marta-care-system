<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Berita')
                ->description('Berita berstatus Publis tampil di /berita.')
                ->schema([
                    TextInput::make('slug')->label('Slug (URL)')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Contoh: kegiatan-bakti-sosial-2026'),
                    TextInput::make('title')->label('Judul Berita')->maxLength(255)->required(),
                    FileUpload::make('cover_path')->label('Foto Sampul')->image()->disk('public')->directory('posts')->maxSize(5120),
                    Textarea::make('body')->label('Isi Berita')->rows(10),
                    Select::make('status')->label('Status')->options(['draft' => 'Draft', 'published' => 'Publis'])->required(),
                    DateTimePicker::make('published_at')->label('Tanggal Publis')->native(false)->seconds(false)->displayFormat('d/m/Y H:i'),
                ])
                ->columns(2),
        ]);
    }
}
