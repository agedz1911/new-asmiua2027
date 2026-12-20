<?php

namespace App\Filament\Resources\Sponsors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\HtmlString;
use Filament\Schemas\Schema;

class SponsorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company')
                    ->label('Company Name'),
                TextInput::make('website')
                    ->url(),
                Select::make('category_id')
                    ->label('Category')
                    ->native(false)
                    ->options(\App\Models\CategorySponsor::pluck('name', 'id')),
                TextInput::make('no_urut')
                    ->minValue(1)
                    ->numeric(),
                FileUpload::make('logo')
                    ->label('Images')
                    ->helperText(new HtmlString('<small style="color:red; "><sup>*</sup><i>Max 2Mb</i></small>'))
                    ->maxSize(2048)
                    ->downloadable()
                    ->reorderable()
                    ->panelLayout('grid')
                    ->image()
                    ->imageEditor()
                    ->directory('sponsor')
                    ->disk('public'),
                Toggle::make('is_active')
                    ->inline()
                    ->default(true),
                MarkdownEditor::make('company_profile')
                    ->columnSpanFull(),
            ]);
    }
}
