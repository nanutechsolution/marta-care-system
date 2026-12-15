<?php

namespace App\Filament\Resources\MonitoringVisits\Pages;

use App\Filament\Resources\MonitoringVisits\MonitoringVisitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMonitoringVisit extends EditRecord
{
    protected static string $resource = MonitoringVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
