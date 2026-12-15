<?php

namespace App\Filament\Resources\Distributions\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DistributionItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Barang yang Diserahkan';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('assistance_item_id')
                ->label('Barang Bantuan')
                ->relationship('item', 'name')
                ->searchable()
                ->preload()
                ->required(),
            TextInput::make('qty')
                ->label('Jumlah')
                ->numeric()
                ->step(0.01)
                ->required()
                ->helperText('Sesuai satuan barang (paket, kg, dus).'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('item.name')->label('Barang')->searchable(),
                TextColumn::make('qty')->label('Jumlah')->numeric(decimalPlaces: 2),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Barang'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }
}
