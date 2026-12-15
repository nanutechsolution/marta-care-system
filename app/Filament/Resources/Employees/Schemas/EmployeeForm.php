<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pegawai')
                ->description('Hubungkan ke akun login hanya bila pegawai memiliki akses panel.')
                ->schema([
                    TextInput::make('full_name')->label('Nama Lengkap')->maxLength(255)->required(),
                    Select::make('user_id')->label('Akun Login')->relationship('user', 'name')->searchable()->preload(),
                    Select::make('division_id')->label('Divisi')->relationship('division', 'name')->searchable()->preload(),
                    Select::make('position_id')->label('Jabatan')->relationship('position', 'name')->searchable()->preload(),
                    Select::make('employment_status')->label('Status Kepegawaian')->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])->required(),
                ])
                ->columns(2),
        ]);
    }
}
