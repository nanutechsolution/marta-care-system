<?php

namespace App\Filament\Resources\Findings\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FindingFollowupsRelationManager extends RelationManager
{
    protected static string $relationship = 'followups';

    protected static ?string $title = 'Tindak Lanjut';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('description')->label('Langkah Tindak Lanjut')->required()->rows(3),
            DatePicker::make('due_at')->label('Batas Waktu')->native(false)->displayFormat('d/m/Y'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('description')->label('Tindak Lanjut')->wrap()->limit(80),
                TextColumn::make('due_at')->label('Jatuh Tempo')->date('d/m/Y')->placeholder('-'),
                TextColumn::make('done_at')->label('Selesai')->dateTime('d/m/Y H:i')->placeholder('Belum selesai'),
            ])
            ->headerActions([CreateAction::make()->label('Tambah Tindak Lanjut')])
            ->recordActions([
                Action::make('tandaiSelesai')
                    ->label('Tandai Selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record): bool => $record->done_at === null)
                    ->requiresConfirmation()
                    ->action(function ($record): void {
                        $record->update(['done_at' => now(), 'done_by' => auth()->id()]);
                        Notification::make()->title('Tindak lanjut selesai')->success()->send();
                    }),
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }
}
