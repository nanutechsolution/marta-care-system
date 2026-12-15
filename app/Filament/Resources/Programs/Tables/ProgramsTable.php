<?php

namespace App\Filament\Resources\Programs\Tables;

use App\Models\Program;
use App\Services\Programs\ProgramApprovalService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Kode')->searchable()->sortable(),
                TextColumn::make('name')->label('Nama Program')->searchable()->sortable()->weight('bold')->description(fn ($record) => $record->category?->name),
                TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn (string $state): string => match ($state) {
                    'draft' => 'Draft', 'pending' => 'Menunggu Persetujuan', 'approved' => 'Disetujui', 'active' => 'Aktif', 'closed' => 'Ditutup', default => $state
                })
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray', 'pending' => 'warning', 'approved' => 'info', 'active' => 'success', 'closed' => 'danger', default => 'gray'
                    })
                    ->icon(fn (string $state): ?string => match ($state) {
                        'active' => 'heroicon-m-check-circle', 'pending' => 'heroicon-m-clock', default => null
                    }),
                TextColumn::make('period_start')->label('Mulai')->date('d/m/Y')->sortable(),
                TextColumn::make('pic.full_name')->label('Penanggung Jawab')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(['draft' => 'Draft', 'pending' => 'Menunggu Persetujuan', 'approved' => 'Disetujui', 'active' => 'Aktif', 'closed' => 'Ditutup']),
                SelectFilter::make('category')->label('Kategori')->relationship('category', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('ajukan')
                    ->label('Ajukan')
                    ->icon('heroicon-o-paper-airplane')
                    ->visible(fn (Program $record): bool => $record->status === Program::STATUS_DRAFT)
                    ->requiresConfirmation()
                    ->modalHeading('Ajukan program untuk persetujuan?')
                    ->modalDescription('Program akan berstatus Menunggu Persetujuan dan tidak dapat diubah statusnya oleh staf.')
                    ->action(function (Program $record): void {
                        app(ProgramApprovalService::class)->submit($record);
                        Notification::make()->title('Program diajukan')->success()->send();
                    }),
                Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Program $record): bool => $record->status === Program::STATUS_PENDING && auth()->user()?->hasAnyRole(['super_admin', 'ketua_yayasan']))
                    ->requiresConfirmation()
                    ->modalHeading('Setujui program ini?')
                    ->action(function (Program $record): void {
                        app(ProgramApprovalService::class)->approve(auth()->user(), $record);
                        Notification::make()->title('Program disetujui')->success()->send();
                    }),
                Action::make('aktifkan')
                    ->label('Aktifkan')
                    ->icon('heroicon-o-play')
                    ->color('success')
                    ->visible(fn (Program $record): bool => $record->status === Program::STATUS_APPROVED)
                    ->requiresConfirmation()
                    ->modalHeading('Aktifkan program ini?')
                    ->modalDescription('Kegiatan dan anggaran program dapat berjalan setelah diaktifkan.')
                    ->action(function (Program $record): void {
                        app(ProgramApprovalService::class)->activate($record);
                        Notification::make()->title('Program aktif')->success()->send();
                    }),
                Action::make('tutup')
                    ->label('Tutup Program')
                    ->icon('heroicon-o-archive-box')
                    ->color('danger')
                    ->visible(fn (Program $record): bool => $record->status !== Program::STATUS_CLOSED)
                    ->requiresConfirmation()
                    ->modalHeading('Tutup program ini?')
                    ->modalDescription('Program yang ditutup tidak dapat menerima kegiatan baru. Tindakan ini tercatat di audit.')
                    ->action(function (Program $record): void {
                        app(ProgramApprovalService::class)->close($record);
                        Notification::make()->title('Program ditutup')->success()->send();
                    }),
                EditAction::make()->label('Ubah'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ])
            ->emptyStateHeading('Belum ada data')
            ->emptyStateDescription('Data yang dibuat akan tampil di sini. Gunakan tombol Tambah untuk memulai.');
    }
}
