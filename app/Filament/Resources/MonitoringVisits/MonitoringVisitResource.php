<?php

namespace App\Filament\Resources\MonitoringVisits;

use App\Filament\Resources\MonitoringVisits\Pages\CreateMonitoringVisit;
use App\Filament\Resources\MonitoringVisits\Pages\EditMonitoringVisit;
use App\Filament\Resources\MonitoringVisits\Pages\ListMonitoringVisits;
use App\Filament\Resources\MonitoringVisits\RelationManagers\VisitFindingsRelationManager;
use App\Filament\Resources\MonitoringVisits\Schemas\MonitoringVisitForm;
use App\Filament\Resources\MonitoringVisits\Tables\MonitoringVisitsTable;
use App\Models\MonitoringVisit;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MonitoringVisitResource extends Resource
{
    protected static ?string $model = MonitoringVisit::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static \UnitEnum|string|null $navigationGroup = 'Monitoring & Evaluasi';

    protected static ?string $modelLabel = 'Kunjungan Monitoring';

    protected static ?string $pluralModelLabel = 'Kunjungan Monitoring';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return MonitoringVisitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MonitoringVisitsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            VisitFindingsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMonitoringVisits::route('/'),
            'create' => CreateMonitoringVisit::route('/create'),
            'edit' => EditMonitoringVisit::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
