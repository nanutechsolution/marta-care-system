<?php

namespace App\Filament\Resources\ActivityReports;

use App\Filament\Resources\ActivityReports\Pages\CreateActivityReport;
use App\Filament\Resources\ActivityReports\Pages\EditActivityReport;
use App\Filament\Resources\ActivityReports\Pages\ListActivityReports;
use App\Filament\Resources\ActivityReports\Pages\ViewActivityReport;
use App\Filament\Resources\ActivityReports\Schemas\ActivityReportForm;
use App\Filament\Resources\ActivityReports\Schemas\ActivityReportInfolist;
use App\Filament\Resources\ActivityReports\Tables\ActivityReportsTable;
use App\Models\ActivityReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ActivityReportResource extends Resource
{
    protected static ?string $model = ActivityReport::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static \UnitEnum|string|null $navigationGroup = 'Kegiatan';

    protected static ?string $modelLabel = 'Laporan Kegiatan';

    protected static ?string $pluralModelLabel = 'Laporan Kegiatan';

    protected static ?string $recordTitleAttribute = 'activity_id';

    public static function form(Schema $schema): Schema
    {
        return ActivityReportForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ActivityReportInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivityReportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityReports::route('/'),
            'create' => CreateActivityReport::route('/create'),
            'view' => ViewActivityReport::route('/{record}'),
            'edit' => EditActivityReport::route('/{record}/edit'),
        ];
    }
}
