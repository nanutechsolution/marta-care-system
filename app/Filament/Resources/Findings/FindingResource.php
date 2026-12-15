<?php

namespace App\Filament\Resources\Findings;

use App\Filament\Resources\Findings\Pages\CreateFinding;
use App\Filament\Resources\Findings\Pages\EditFinding;
use App\Filament\Resources\Findings\Pages\ListFindings;
use App\Filament\Resources\Findings\RelationManagers\FindingFollowupsRelationManager;
use App\Filament\Resources\Findings\Schemas\FindingForm;
use App\Filament\Resources\Findings\Tables\FindingsTable;
use App\Models\Finding;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FindingResource extends Resource
{
    protected static ?string $model = Finding::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static \UnitEnum|string|null $navigationGroup = 'Monitoring & Evaluasi';

    protected static ?string $modelLabel = 'Temuan';

    protected static ?string $pluralModelLabel = 'Temuan';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return FindingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FindingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            FindingFollowupsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFindings::route('/'),
            'create' => CreateFinding::route('/create'),
            'edit' => EditFinding::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
