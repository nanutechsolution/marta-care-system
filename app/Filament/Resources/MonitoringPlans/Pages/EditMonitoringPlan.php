<?php

namespace App\Filament\Resources\MonitoringPlans\Pages;

use App\Filament\Resources\MonitoringPlans\MonitoringPlanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMonitoringPlan extends EditRecord
{
    protected static string $resource = MonitoringPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
