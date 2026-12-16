<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Konten Berita')
                    ->description('Tulis judul dan isi berita. Paragraf baru dipisahkan dengan satu baris kosong.')
                    ->schema([
                        TextInput::make('title')->label('Judul Berita')->maxLength(255)->required()->live(onBlur: true)->columnSpanFull()
                            ->afterStateUpdated(fn ($state, Set $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')->label('Slug (URL)')->maxLength(255)->unique(ignoreRecord: true)->required()->columnSpanFull()
                            ->helperText('Terisi otomatis dari judul — boleh disesuaikan. Contoh: kegiatan-bakti-sosial-2026'),
                        RichEditor::make('body')->label('Isi Berita')->columnSpanFull()
                            ->toolbarButtons([
                                ['bold', 'italic', 'underline', 'strike', 'link'],
                                ['h2', 'h3'],
                                ['blockquote', 'bulletList', 'orderedList'],
                                ['attachFiles'],
                                ['undo', 'redo'],
                            ])
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('posts/body')
                            ->fileAttachmentsMaxSize(5120)
                            ->stickyToolbar()
                            ->minHeight('16rem')
                            ->placeholder('Tulis isi berita di sini… Gunakan tombol H2 untuk subjudul dan tombol daftar untuk poin-poin.')
                            ->helperText('Tulis seperti di dokumen biasa — tebal, subjudul, dan daftar dapat diatur dari toolbar di atas.'),
                    ])
                    ->columns(1)
                    ->columnSpan(2),
                Section::make('Publikasi & Sampul')
                    ->description('Berita berstatus Publis tampil di /berita.')
                    ->schema([
                        FileUpload::make('cover_path')->label('Foto Sampul')->image()->disk('public')->directory('posts')->maxSize(5120)
                            ->helperText('Rasio terbaik 16:10 (mis. 1200×750). Tampil sebagai gambar utama berita.'),
                        Select::make('status')->label('Status')->options(['draft' => 'Draft', 'published' => 'Publis'])->default('draft')->required()
                            ->helperText('Draft hanya terlihat di panel. Publis tampil setelah tanggal publis tercapai.'),
                        DateTimePicker::make('published_at')->label('Tanggal Publis')->native(false)->seconds(false)->displayFormat('d/m/Y H:i')
                            ->helperText('Kosongkan bila status masih Draft.'),
                    ])
                    ->columns(1)
                    ->columnSpan(1),
            ]);
    }
}
