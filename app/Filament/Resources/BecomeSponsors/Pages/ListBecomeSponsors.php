<?php

namespace App\Filament\Resources\BecomeSponsors\Pages;

use App\Filament\Resources\BecomeSponsors\BecomeSponsorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBecomeSponsors extends ListRecords
{
    protected static string $resource = BecomeSponsorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
