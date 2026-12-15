<?php

namespace App\Filament\Resources\Programs\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProgramIndicatorsRelationManager extends RelationManager
{
    protected static string $relationship = 'indicators';

    protected static ?string $title = 'Indikator Keberhasilan';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama Indikator')
                ->required()
                ->helperText('Contoh: Jumlah keluarga terlayani pemeriksaan kesehatan.'),
            TextInput::make('target_value')
                ->label('Target')
                ->numeric()
                ->required(),
            TextInput::make('unit')
                ->label('Satuan')
                ->helperText('Contoh: orang, keluarga, sesi.'),
            Select::make('type')
                ->label('Jenis')
                ->options(['output' => 'Output (keluaran langsung)', 'outcome' => 'Outcome (hasil/dampak)'])
                ->default('output')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Indikator')->searchable(),
                TextColumn::make('target_value')->label('Target')->numeric(decimalPlaces: 2),
                TextColumn::make('unit')->label('Satuan'),
                TextColumn::make('type')->label('Jenis')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'output' => 'info',
                        'outcome' => 'success',
                        default => 'gray',
                    }),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Indikator'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }
}
