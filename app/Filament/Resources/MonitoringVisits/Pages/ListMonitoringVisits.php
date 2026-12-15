<?php

namespace App\Filament\Resources\MonitoringVisits\Pages;

use App\Filament\Resources\MonitoringVisits\MonitoringVisitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMonitoringVisits extends ListRecords
{
    protected static string $resource = MonitoringVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
