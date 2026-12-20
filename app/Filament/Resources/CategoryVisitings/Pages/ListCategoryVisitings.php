<?php

namespace App\Filament\Resources\CategoryVisitings\Pages;

use App\Filament\Resources\CategoryVisitings\CategoryVisitingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryVisitings extends ListRecords
{
    protected static string $resource = CategoryVisitingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
