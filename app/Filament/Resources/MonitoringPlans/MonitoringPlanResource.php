<?php

namespace App\Filament\Resources\MonitoringPlans;

use App\Filament\Resources\MonitoringPlans\Pages\CreateMonitoringPlan;
use App\Filament\Resources\MonitoringPlans\Pages\EditMonitoringPlan;
use App\Filament\Resources\MonitoringPlans\Pages\ListMonitoringPlans;
use App\Filament\Resources\MonitoringPlans\Schemas\MonitoringPlanForm;
use App\Filament\Resources\MonitoringPlans\Tables\MonitoringPlansTable;
use App\Models\MonitoringPlan;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MonitoringPlanResource extends Resource
{
    protected static ?string $model = MonitoringPlan::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-eye';

    protected static \UnitEnum|string|null $navigationGroup = 'Monitoring & Evaluasi';

    protected static ?string $modelLabel = 'Rencana Monitoring';

    protected static ?string $pluralModelLabel = 'Rencana Monitoring';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return MonitoringPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MonitoringPlansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMonitoringPlans::route('/'),
            'create' => CreateMonitoringPlan::route('/create'),
            'edit' => EditMonitoringPlan::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
