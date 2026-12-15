<?php

namespace App\Filament\Resources\AssistanceItems\Pages;

use App\Filament\Resources\AssistanceItems\AssistanceItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssistanceItems extends ListRecords
{
    protected static string $resource = AssistanceItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
