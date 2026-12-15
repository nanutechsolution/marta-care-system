<?php

namespace App\Filament\Resources\MonitoringPlans\Pages;

use App\Filament\Resources\MonitoringPlans\MonitoringPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMonitoringPlans extends ListRecords
{
    protected static string $resource = MonitoringPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
