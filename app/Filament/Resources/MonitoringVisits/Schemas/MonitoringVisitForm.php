<?php

namespace App\Filament\Resources\MonitoringVisits\Schemas;

use App\Models\MonitoringPlan;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MonitoringVisitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Hasil Kunjungan')
                ->description('Catat temuan pada tab Temuan setelah kunjungan disimpan.')
                ->schema([
                    Select::make('monitoring_plan_id')->label('Rencana Monitoring')->options(MonitoringPlan::query()->with('program')->orderByDesc('scheduled_at')->get()->mapWithKeys(fn (MonitoringPlan $p): array => [$p->getKey() => '#'.$p->getKey().' — '.($p->program?->name ?? 'Program').' ('.$p->scheduled_at?->format('d/m/Y').')'])->all())->searchable()->required(),
                    DateTimePicker::make('visited_at')->label('Tanggal Kunjungan')->native(false)->seconds(false)->displayFormat('d/m/Y H:i')->required()->default(now()),
                    Select::make('village_id')->label('Desa/Kelurahan Dikunjungi')->relationship('village', 'full_name')->searchable()->preload(),
                    Select::make('visited_by')->label('Petugas Berkunjung')->relationship('visitor', 'full_name')->searchable()->preload(),
                    Textarea::make('notes')->label('Catatan Kunjungan')->rows(3),
                ])
                ->columns(2),
        ]);
    }
}
