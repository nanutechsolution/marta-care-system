<?php

namespace App\Filament\Resources\Budgets\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BudgetItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Rincian Anggaran per Akun';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('account_id')
                ->label('Akun Anggaran')
                ->relationship('account', 'name')
                ->searchable()
                ->preload()
                ->required()
                ->helperText('Pilih akun beban/aset yang dianggarkan.'),
            Select::make('fund_id')
                ->label('Sumber Dana')
                ->relationship('fund', 'name')
                ->searchable()
                ->preload()
                ->helperText('Kosongkan bila anggaran tidak terikat dana tertentu.'),
            TextInput::make('amount')
                ->label('Jumlah Anggaran (Rp)')
                ->numeric()
                ->step(0.01)
                ->minValue(0)
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('account.name')->label('Akun')->searchable(),
                TextColumn::make('fund.name')->label('Sumber Dana')->placeholder('-'),
                TextColumn::make('amount')->label('Anggaran (Rp)')->money('IDR', locale: 'id_ID'),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Rincian'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }
}
