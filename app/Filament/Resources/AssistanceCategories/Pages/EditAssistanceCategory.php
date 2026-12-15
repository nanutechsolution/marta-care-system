<?php

namespace App\Filament\Resources\AssistanceCategories\Pages;

use App\Filament\Resources\AssistanceCategories\AssistanceCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditAssistanceCategory extends EditRecord
{
    protected static string $resource = AssistanceCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
