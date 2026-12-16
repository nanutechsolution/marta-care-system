<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Program')
                ->description('Lengkapi periode, penanggung jawab, dan sumber pendanaan sebelum diajukan untuk disetujui Ketua.')
                ->schema([
                    TextInput::make('code')->label('Kode Program')->maxLength(255)->unique(ignoreRecord: true)->required()->helperText('Kode unik, contoh: PRG-2026-001.'),
                    TextInput::make('name')->label('Nama Program')->maxLength(255)->required(),
                    Select::make('program_category_id')->label('Kategori')->relationship('category', 'name')->searchable()->preload()->required(),
                    Select::make('pic_employee_id')->label('Penanggung Jawab')->relationship('pic', 'full_name')->searchable()->preload(),
                    DatePicker::make('period_start')->label('Mulai')->native(false)->displayFormat('d/m/Y')->required(),
                    DatePicker::make('period_end')->label('Selesai')->native(false)->displayFormat('d/m/Y')->required(),
                    TextInput::make('funding_source')->label('Sumber Pendanaan')->maxLength(255)->helperText('Contoh: Donatur X, APBD, swadaya. Isi sesuai dokumen resmi.'),
                    Select::make('status')->label('Status')->options(['draft' => 'Draft', 'pending' => 'Menunggu Persetujuan', 'approved' => 'Disetujui', 'active' => 'Aktif', 'closed' => 'Ditutup'])->default('draft')->disabled(),
                    Textarea::make('description')->label('Deskripsi Program')->rows(3),
                    FileUpload::make('cover_path')->label('Foto Sampul Program')->image()->disk('public')->directory('covers/programs')->maxSize(5120)->helperText('Tampil di kartu program pada website publik. Kosongkan untuk memakai tampilan inisial.'),
                ])
                ->columns(2),
        ]);
    }
}
