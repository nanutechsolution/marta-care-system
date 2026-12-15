<?php

namespace App\Filament\Resources\AssistanceCategories\Pages;

use App\Filament\Resources\AssistanceCategories\AssistanceCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssistanceCategories extends ListRecords
{
    protected static string $resource = AssistanceCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
