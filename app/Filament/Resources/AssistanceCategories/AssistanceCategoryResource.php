<?php

namespace App\Filament\Resources\AssistanceCategories;

use App\Filament\Resources\AssistanceCategories\Pages\CreateAssistanceCategory;
use App\Filament\Resources\AssistanceCategories\Pages\EditAssistanceCategory;
use App\Filament\Resources\AssistanceCategories\Pages\ListAssistanceCategories;
use App\Filament\Resources\AssistanceCategories\Schemas\AssistanceCategoryForm;
use App\Filament\Resources\AssistanceCategories\Tables\AssistanceCategoriesTable;
use App\Models\AssistanceCategory;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AssistanceCategoryResource extends Resource
{
    protected static ?string $model = AssistanceCategory::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static \UnitEnum|string|null $navigationGroup = 'Bantuan & Gudang';

    protected static ?string $modelLabel = 'Kategori Bantuan';

    protected static ?string $pluralModelLabel = 'Kategori Bantuan';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AssistanceCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssistanceCategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssistanceCategories::route('/'),
            'create' => CreateAssistanceCategory::route('/create'),
            'edit' => EditAssistanceCategory::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
