<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Dokumen')
                ->description('Klasifikasi mengendalikan siapa yang boleh membuka dokumen ini.')
                ->schema([
                    TextInput::make('title')->label('Judul Dokumen')->maxLength(255)->required(),
                    TextInput::make('category')->label('Kategori')->maxLength(255)->helperText('Contoh: Surat Masuk, MoU, Proposal, Legalitas, Bukti'),
                    Select::make('classification')->label('Klasifikasi')->options(['public' => 'Publik', 'internal' => 'Internal', 'confidential' => 'Rahasia'])->required()->helperText('Rahasia hanya untuk Ketua, Sekretaris, Bendahara, Auditor, Super Admin.'),
                    FileUpload::make('file_path')->label('Berkas')->disk('local')->directory('documents')->maxSize(10240)->required(),
                    Textarea::make('description')->label('Keterangan')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
