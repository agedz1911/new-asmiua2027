<?php

namespace App\Filament\Resources\CategoryVisitings;

use App\Filament\Resources\CategoryVisitings\Pages\CreateCategoryVisiting;
use App\Filament\Resources\CategoryVisitings\Pages\EditCategoryVisiting;
use App\Filament\Resources\CategoryVisitings\Pages\ListCategoryVisitings;
use App\Filament\Resources\CategoryVisitings\Schemas\CategoryVisitingForm;
use App\Filament\Resources\CategoryVisitings\Tables\CategoryVisitingsTable;
use App\Models\CategoryVisiting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CategoryVisitingResource extends Resource
{
    protected static ?string $model = CategoryVisiting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::GlobeAlt;

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    protected static ?string $navigationLabel = 'Visitings';

    protected static ?int $navigationSort = 8;

    public static function form(Schema $schema): Schema
    {
        return CategoryVisitingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoryVisitingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\VisitingsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategoryVisitings::route('/'),
            'create' => CreateCategoryVisiting::route('/create'),
            'edit' => EditCategoryVisiting::route('/{record}/edit'),
        ];
    }
}
