<?php

namespace App\Filament\Resources\BecomeSponsors;

use App\Filament\Resources\BecomeSponsors\Pages\CreateBecomeSponsor;
use App\Filament\Resources\BecomeSponsors\Pages\EditBecomeSponsor;
use App\Filament\Resources\BecomeSponsors\Pages\ListBecomeSponsors;
use App\Filament\Resources\BecomeSponsors\Schemas\BecomeSponsorForm;
use App\Filament\Resources\BecomeSponsors\Tables\BecomeSponsorsTable;
use App\Models\BecomeSponsor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BecomeSponsorResource extends Resource
{
    protected static ?string $model = BecomeSponsor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentCurrencyDollar;

    protected static string|UnitEnum|null $navigationGroup = 'Section';

    public static function form(Schema $schema): Schema
    {
        return BecomeSponsorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BecomeSponsorsTable::configure($table);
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
            'index' => ListBecomeSponsors::route('/'),
            'create' => CreateBecomeSponsor::route('/create'),
            'edit' => EditBecomeSponsor::route('/{record}/edit'),
        ];
    }
}
