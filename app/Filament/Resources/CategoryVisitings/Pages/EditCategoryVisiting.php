<?php

namespace App\Filament\Resources\CategoryVisitings\Pages;

use App\Filament\Resources\CategoryVisitings\CategoryVisitingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoryVisiting extends EditRecord
{
    protected static string $resource = CategoryVisitingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
