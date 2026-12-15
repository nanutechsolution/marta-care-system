<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use App\Models\Beneficiary;
use App\Models\Program;
use App\Models\StockMovement;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Ringkasan Yayasan';

    protected ?string $description = 'Angka dihitung langsung dari data tersimpan.';

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        return [
            Stat::make('Program Aktif', Program::active()->count())
                ->description('dari total '.Program::count().' program')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('success'),
            Stat::make('Kegiatan Bulan Ini', Activity::query()->whereBetween('scheduled_at', [now()->startOfMonth(), now()->endOfMonth()])->count())
                ->description(now()->translatedFormat('F Y'))
                ->icon('heroicon-o-calendar-days')
                ->color('info'),
            Stat::make('Penerima Manfaat Terdata', Beneficiary::count())
                ->description(Beneficiary::where('verification_status', 'terverifikasi')->count().' terverifikasi')
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('Mutasi Stok Bulan Ini', StockMovement::whereBetween('moved_at', [now()->startOfMonth(), now()->endOfMonth()])->count())
                ->description('barang masuk, keluar & penyesuaian')
                ->icon('heroicon-o-arrows-right-left')
                ->color('warning'),
        ];
    }
}
