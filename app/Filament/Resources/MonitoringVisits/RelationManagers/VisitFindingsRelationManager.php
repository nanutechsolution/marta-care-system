<?php

namespace App\Filament\Resources\MonitoringVisits\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VisitFindingsRelationManager extends RelationManager
{
    protected static string $relationship = 'findings';

    protected static ?string $title = 'Temuan Monitoring';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('description')->label('Uraian Temuan')->required()->rows(3),
            Select::make('severity')->label('Tingkat Keparahan')
                ->options(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'])
                ->default('sedang')->required(),
            Select::make('status')->label('Status')
                ->options(['terbuka' => 'Terbuka', 'ditindaklanjuti' => 'Ditindaklanjuti', 'selesai' => 'Selesai'])
                ->default('terbuka')->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('description')->label('Temuan')->wrap()->limit(100),
                TextColumn::make('severity')->label('Keparahan')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'rendah' => 'success',
                        'sedang' => 'warning',
                        'tinggi' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'terbuka' => 'danger',
                        'ditindaklanjuti' => 'warning',
                        'selesai' => 'success',
                        default => 'gray',
                    }),
            ])
            ->headerActions([CreateAction::make()->label('Tambah Temuan')])
            ->recordActions([EditAction::make()->label('Ubah'), DeleteAction::make()->label('Hapus')]);
    }
}
