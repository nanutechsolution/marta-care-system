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

class ActivityAssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assignments';

    protected static ?string $title = 'Penugasan Petugas';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('employee_id')
                ->label('Petugas')
                ->relationship('employee', 'full_name')
                ->searchable()
                ->preload()
                ->required()
                ->helperText('Petugas akan melihat kegiatan ini di panel/PWA miliknya.'),
            TextInput::make('role')
                ->label('Peran dalam Kegiatan')
                ->helperText('Contoh: Koordinator lapangan, Pencatat, Dokumentasi.'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.full_name')->label('Petugas')->searchable(),
                TextColumn::make('role')->label('Peran'),
            ])
            ->headerActions([
                CreateAction::make()->label('Tugaskan Petugas'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Lepas Penugasan'),
            ]);
    }
}
