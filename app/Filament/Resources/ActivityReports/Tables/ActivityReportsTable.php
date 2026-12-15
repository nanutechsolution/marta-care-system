<?php

namespace App\Filament\Resources\ActivityReports\Tables;

use App\Models\ActivityReport;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivityReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('activity.scheduled_at')->label('Jadwal Kegiatan')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('activity.name')->label('Kegiatan')->searchable()->weight('bold')->description(fn ($record) => $record->activity?->program?->name),
                TextColumn::make('realization_amount')->label('Realisasi (Rp)')->money('IDR', locale: 'id_ID'),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'disetujui' => 'success',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'disetujui' => 'heroicon-m-check-circle',
                        default => null,
                    }),
                TextColumn::make('approver.name')->label('Disetujui Oleh')->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['draft' => 'Draft', 'disetujui' => 'Disetujui']),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('setujui')
                    ->label('Setujui Laporan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (ActivityReport $record): bool => $record->status === 'draft' && auth()->user()?->hasAnyRole(['super_admin', 'koordinator_program']))
                    ->requiresConfirmation()
                    ->modalHeading('Setujui laporan kegiatan ini?')
                    ->modalDescription('Laporan yang disetujui menjadi dasar realisasi kegiatan pada monitoring dan laporan program.')
                    ->action(function (ActivityReport $record): void {
                        $record->update([
                            'status' => 'disetujui',
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                        ]);
                        Notification::make()->title('Laporan kegiatan disetujui')->success()->send();
                    }),
                EditAction::make()->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum ada laporan kegiatan')
            ->emptyStateDescription('Laporan dari kegiatan yang dilaksanakan akan tampil di sini.');
    }
}
