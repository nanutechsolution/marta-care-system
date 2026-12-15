<?php

namespace App\Filament\Resources\Beneficiaries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BeneficiaryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Penerima Manfaat')
                ->description('NIK tersimpan terenkripsi dan hanya dipakai untuk mencegah pendataan ganda.')
                ->schema([
                    TextInput::make('full_name')->label('Nama Lengkap')->maxLength(255)->required(),
                    TextInput::make('nik_encrypted')->label('NIK')->password()->revealable()->helperText('16 digit. Ditampilkan terenkripsi di database; tidak pernah dibagikan ke publik.'),
                    DatePicker::make('birth_date')->label('Tanggal Lahir')->native(false)->displayFormat('d/m/Y'),
                    Select::make('gender')->label('Jenis Kelamin')->options(['L' => 'Laki-laki', 'P' => 'Perempuan']),
                    Select::make('village_id')->label('Desa/Kelurahan')->relationship('village', 'full_name')->searchable()->preload(),
                    TextInput::make('household_size')->label('Jumlah Anggota Keluarga')->numeric(),
                    Textarea::make('address_detail')->label('Alamat Lengkap')->rows(3),
                    Select::make('verification_status')->label('Status Verifikasi')->options(['belum_terverifikasi' => 'Belum Terverifikasi', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak'])->required(),
                ])
                ->columns(2),
        ]);
    }
}
