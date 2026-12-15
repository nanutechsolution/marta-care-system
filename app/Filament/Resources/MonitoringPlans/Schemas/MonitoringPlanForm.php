<?php

namespace App\Filament\Resources\MonitoringPlans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MonitoringPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Rencana Monitoring')
                ->description('')
                ->schema([
                    Select::make('program_id')->label('Program')->relationship('program', 'name')->searchable()->preload()->required(),
                    DateTimePicker::make('scheduled_at')->label('Jadwal Monitoring')->native(false)->seconds(false)->displayFormat('d/m/Y H:i')->required(),
                    Select::make('assigned_to')->label('Petugas Monitoring')->relationship('assignee', 'full_name')->searchable()->preload(),
                    Select::make('status')->label('Status')->options(['terjadwal' => 'Terjadwal', 'selesai' => 'Selesai', 'batal' => 'Batal'])->required(),
                ])
                ->columns(2),
        ]);
    }
}
