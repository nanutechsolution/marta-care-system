<?php

namespace App\Filament\Resources\FiscalYears\RelationManagers;

use App\Models\AccountingPeriod;
use App\Services\Accounting\JournalService;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FiscalYearPeriodsRelationManager extends RelationManager
{
    protected static string $relationship = 'periods';

    protected static ?string $title = 'Periode Akuntansi';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('month')
                ->label('Bulan (1–12)')
                ->numeric()
                ->minValue(1)
                ->maxValue(12)
                ->required(),
            DatePicker::make('start_date')
                ->label('Tanggal Mulai')
                ->native(false)
                ->displayFormat('d/m/Y')
                ->required(),
            DatePicker::make('end_date')
                ->label('Tanggal Selesai')
                ->native(false)
                ->displayFormat('d/m/Y')
                ->required(),
            Toggle::make('is_closed')
                ->label('Periode Ditutup')
                ->disabled()
                ->helperText('Penutupan dilakukan lewat tombol Tutup Periode (Bendahara).'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('month')->label('Bulan')
                    ->formatStateUsing(fn (int $state): string => Carbon::createFromFormat('!m', $state)->translatedFormat('F')),
                TextColumn::make('start_date')->label('Mulai')->date('d/m/Y'),
                TextColumn::make('end_date')->label('Selesai')->date('d/m/Y'),
                IconColumn::make('is_closed')->label('Ditutup')->boolean(),
            ])
            ->defaultSort('month')
            ->headerActions([
                CreateAction::make()->label('Tambah Periode'),
            ])
            ->recordActions([
                Action::make('tutupPeriode')
                    ->label('Tutup Periode')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->visible(fn (AccountingPeriod $record): bool => ! $record->is_closed && auth()->user()?->hasAnyRole(['super_admin', 'bendahara']))
                    ->requiresConfirmation()
                    ->modalHeading('Tutup periode ini?')
                    ->modalDescription('Periode yang ditutup tidak dapat menerima posting jurnal baru. Tindakan ini tercatat.')
                    ->action(function (AccountingPeriod $record): void {
                        app(JournalService::class)->closePeriod(auth()->user(), $record);
                        Notification::make()->title('Periode ditutup')->success()->send();
                    }),
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ]);
    }
}
