<?php

namespace App\Filament\Resources\Findings\Schemas;

use App\Models\MonitoringVisit;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FindingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Temuan')
                ->description('')
                ->schema([
                    Select::make('monitoring_visit_id')->label('Kunjungan')->options(MonitoringVisit::query()->with('plan.program')->orderByDesc('visited_at')->get()->mapWithKeys(fn (MonitoringVisit $v): array => [$v->getKey() => ($v->plan?->program?->name ?? 'Program').' — '.$v->visited_at?->format('d/m/Y H:i')])->all())->searchable()->required(),
                    Textarea::make('description')->label('Uraian Temuan')->required()->rows(3),
                    Select::make('severity')->label('Tingkat Keparahan')->options(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'])->required(),
                    Select::make('status')->label('Status')->options(['terbuka' => 'Terbuka', 'ditindaklanjuti' => 'Ditindaklanjuti', 'selesai' => 'Selesai'])->required(),
                ])
                ->columns(2),
        ]);
    }
}
