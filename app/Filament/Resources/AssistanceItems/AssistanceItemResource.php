<?php

namespace App\Filament\Resources\AssistanceItems;

use App\Filament\Resources\AssistanceItems\Pages\CreateAssistanceItem;
use App\Filament\Resources\AssistanceItems\Pages\EditAssistanceItem;
use App\Filament\Resources\AssistanceItems\Pages\ListAssistanceItems;
use App\Filament\Resources\AssistanceItems\Schemas\AssistanceItemForm;
use App\Filament\Resources\AssistanceItems\Tables\AssistanceItemsTable;
use App\Models\AssistanceItem;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AssistanceItemResource extends Resource
{
    protected static ?string $model = AssistanceItem::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static \UnitEnum|string|null $navigationGroup = 'Bantuan & Gudang';

    protected static ?string $modelLabel = 'Barang Bantuan';

    protected static ?string $pluralModelLabel = 'Barang Bantuan';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AssistanceItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AssistanceItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAssistanceItems::route('/'),
            'create' => CreateAssistanceItem::route('/create'),
            'edit' => EditAssistanceItem::route('/{record}/edit'),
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
