<?php

namespace App\Filament\Resources\BecomeSponsors\Pages;

use App\Filament\Resources\BecomeSponsors\BecomeSponsorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBecomeSponsor extends EditRecord
{
    protected static string $resource = BecomeSponsorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
