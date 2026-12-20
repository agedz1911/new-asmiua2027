<?php

namespace App\Filament\Resources\ScheduleSessions;

use App\Filament\Resources\ScheduleSessions\Pages\CreateScheduleSession;
use App\Filament\Resources\ScheduleSessions\Pages\EditScheduleSession;
use App\Filament\Resources\ScheduleSessions\Pages\ListScheduleSessions;
use App\Filament\Resources\ScheduleSessions\Schemas\ScheduleSessionForm;
use App\Filament\Resources\ScheduleSessions\Tables\ScheduleSessionsTable;
use App\Models\ScheduleSession;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ScheduleSessionResource extends Resource
{
    protected static ?string $model = ScheduleSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PresentationChartLine;

    protected static ?string $navigationLabel = 'Program at Glance';

    protected static string|UnitEnum|null $navigationGroup = 'Pages';
    // protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return ScheduleSessionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ScheduleSessionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\SchedulesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListScheduleSessions::route('/'),
            'create' => CreateScheduleSession::route('/create'),
            'edit' => EditScheduleSession::route('/{record}/edit'),
        ];
    }
}
