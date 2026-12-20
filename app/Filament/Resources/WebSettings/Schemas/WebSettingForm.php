<?php

namespace App\Filament\Resources\WebSettings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\HtmlString;
use Filament\Schemas\Schema;

class WebSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('site_name'),
                TagsInput::make('site_keywords'),
                FileUpload::make('site_logo')
                    ->helperText(new HtmlString('<small style="color:red; "><sup>*</sup><i>Max 2Mb</i></small>'))
                    ->maxSize(2048)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->image()
                    ->imageEditor()
                    ->directory('websettings')
                    ->disk('public'),
                FileUpload::make('site_favicon')
                    ->helperText(new HtmlString('<small style="color:red; "><sup>*</sup><i>Max 2Mb</i></small>'))
                    ->maxSize(2048)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->directory('websettings')
                    ->disk('public'),
                Textarea::make('site_description')
                    ->columnSpanFull(),
            ]);
    }
}
