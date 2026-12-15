<?php

namespace App\Filament\Resources\Distributions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DistributionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Distribusi')
                ->description('Satu penerima dalam satu kegiatan. Lampirkan foto bukti penerimaan.')
                ->schema([
                    Select::make('activity_id')->label('Kegiatan')->relationship('activity', 'name')->searchable()->preload()->required(),
                    Select::make('beneficiary_id')->label('Penerima Manfaat')->relationship('beneficiary', 'full_name')->searchable()->preload()->required(),
                    Select::make('warehouse_id')->label('Gudang Asal Barang')->relationship('warehouse', 'name')->searchable()->preload()->helperText('Stok gudang ini berkurang otomatis saat distribusi diverifikasi.'),
                    DateTimePicker::make('distributed_at')->label('Tanggal Penyerahan')->native(false)->seconds(false)->displayFormat('d/m/Y H:i')->required()->default(now()),
                    FileUpload::make('proof_path')->label('Foto Bukti Penerimaan')->image()->disk('public')->directory('distributions')->maxSize(5120)->helperText('Foto penerima saat menerima bantuan (izin penerima).'),
                    Select::make('status')->label('Status')->options(['draft' => 'Draft', 'terverifikasi' => 'Terverifikasi'])->required(),
                ])
                ->columns(2),
        ]);
    }
}
