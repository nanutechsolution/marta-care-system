<?php

namespace App\Filament\Resources\StockMovements\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StockMovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Catat Mutasi Stok')
                ->description('Stok keluar tidak boleh melebihi saldo gudang. Mutasi tercatat tidak dapat diubah — koreksi memakai Jenis Penyesuaian.')
                ->schema([
                    Select::make('assistance_item_id')->label('Barang')->relationship('item', 'name')->searchable()->preload()->required(),
                    Select::make('warehouse_id')->label('Gudang')->relationship('warehouse', 'name')->searchable()->preload()->required(),
                    Select::make('type')->label('Jenis Mutasi')->options(['masuk' => 'Barang Masuk', 'keluar' => 'Barang Keluar', 'penyesuaian' => 'Penyesuaian (koreksi)'])->required(),
                    TextInput::make('qty')->label('Jumlah')->numeric()->step(0.01)->required()->helperText('Penyesuaian boleh negatif (pengurangan karena selisih).'),
                    DateTimePicker::make('moved_at')->label('Tanggal Mutasi')->native(false)->seconds(false)->displayFormat('d/m/Y H:i')->required()->default(now()),
                    Textarea::make('notes')->label('Catatan')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
