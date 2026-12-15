<?php

namespace App\Filament\Resources\AssistanceItems\Pages;

use App\Filament\Resources\AssistanceItems\AssistanceItemResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditAssistanceItem extends EditRecord
{
    protected static string $resource = AssistanceItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
