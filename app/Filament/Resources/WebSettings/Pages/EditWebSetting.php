<?php

namespace App\Filament\Resources\WebSettings\Pages;

use App\Filament\Resources\WebSettings\WebSettingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWebSetting extends EditRecord
{
    protected static string $resource = WebSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
