<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Kegiatan')
                ->description('Jadwalkan kegiatan di bawah program yang aktif, lalu tugaskan petugas pada tab Penugasan.')
                ->schema([
                    Select::make('program_id')->label('Program')->relationship('program', 'name')->searchable()->preload()->required(),
                    TextInput::make('name')->label('Nama Kegiatan')->maxLength(255)->required(),
                    DateTimePicker::make('scheduled_at')->label('Tanggal & Waktu')->native(false)->seconds(false)->displayFormat('d/m/Y H:i')->required(),
                    Select::make('village_id')->label('Desa/Kelurahan Lokasi')->relationship('village', 'full_name')->searchable()->preload(),
                    TextInput::make('location_note')->label('Catatan Lokasi')->maxLength(255)->helperText('Nama tempat bila bukan di desa, contoh: Balai Desa.'),
                    TextInput::make('latitude')->label('Lintang (Latitude)')->numeric()->step(0.0000001),
                    TextInput::make('longitude')->label('Bujur (Longitude)')->numeric()->step(0.0000001),
                    Select::make('status')->label('Status')->options(['terjadwal' => 'Terjadwal', 'berlangsung' => 'Berlangsung', 'selesai' => 'Selesai', 'batal' => 'Batal'])->disabled(),
                ])
                ->columns(2),
        ]);
    }
}
