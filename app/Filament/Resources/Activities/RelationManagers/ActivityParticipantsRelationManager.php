<?php

namespace App\Filament\Resources\Activities\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityParticipantsRelationManager extends RelationManager
{
    protected static string $relationship = 'participants';

    protected static ?string $title = 'Peserta Kegiatan';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('beneficiary_id')
                ->label('Penerima Manfaat Terdata')
                ->relationship('beneficiary', 'full_name')
                ->searchable()
                ->preload()
                ->helperText('Pilih bila peserta sudah terdata sebagai penerima manfaat.'),
            TextInput::make('full_name')
                ->label('Nama Peserta (belum terdata)')
                ->helperText('Isi bila peserta belum ada di data penerima manfaat.'),
            Select::make('attendance')
                ->label('Kehadiran')
                ->options(['hadir' => 'Hadir', 'izin' => 'Izin', 'tidak_hadir' => 'Tidak Hadir'])
                ->default('hadir')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('beneficiary.full_name')->label('Penerima Terdata')->searchable()->placeholder('-'),
                TextColumn::make('full_name')->label('Nama Peserta')->searchable()->placeholder('-'),
                TextColumn::make('attendance')->label('Kehadiran')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hadir' => 'success',
                        'izin' => 'warning',
                        default => 'danger',
                    }),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Peserta'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }
}
