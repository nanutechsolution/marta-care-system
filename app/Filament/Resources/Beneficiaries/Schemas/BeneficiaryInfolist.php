<?php

namespace App\Filament\Resources\Beneficiaries\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BeneficiaryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Penerima Manfaat')
                    ->description('Data pribadi hanya untuk pengguna berwenang; NIK tidak ditampilkan di halaman ini.')
                    ->schema([
                        TextEntry::make('full_name')->label('Nama Lengkap')->weight('bold'),
                        TextEntry::make('nik_state')->label('NIK')
                            ->state(fn ($record): string => $record->nik_hash ? 'Terenkripsi di database' : 'Belum diisi'),
                        TextEntry::make('birth_date')->label('Tanggal Lahir')->date('d/m/Y')->placeholder('-'),
                        TextEntry::make('gender')->label('Jenis Kelamin')->placeholder('-')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                                default => '-',
                            }),
                        TextEntry::make('village.full_name')->label('Desa/Kelurahan')->placeholder('-'),
                        TextEntry::make('household_size')->label('Jumlah Anggota Keluarga')->placeholder('-'),
                        TextEntry::make('address_detail')->label('Alamat Lengkap')->placeholder('-')->columnSpanFull(),
                        TextEntry::make('verification_status')->label('Status Verifikasi')->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'terverifikasi' => 'success',
                                'belum_terverifikasi' => 'warning',
                                'ditolak' => 'danger',
                                default => 'gray',
                            }),
                    ])
                    ->columns(2),
            ]);
    }
}
