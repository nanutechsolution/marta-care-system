<?php

namespace App\Filament\Resources\Beneficiaries\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BeneficiaryFamiliesRelationManager extends RelationManager
{
    protected static string $relationship = 'families';

    protected static ?string $title = 'Anggota Keluarga';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('relation')
                ->label('Hubungan')
                ->required()
                ->helperText('Contoh: Suami, Istri, Anak, Orang tua.'),
            TextInput::make('full_name')
                ->label('Nama Anggota Keluarga')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Nama')->searchable(),
                TextColumn::make('relation')->label('Hubungan'),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Anggota'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }
}
