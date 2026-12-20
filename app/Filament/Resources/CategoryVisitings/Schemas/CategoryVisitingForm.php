<?php

namespace App\Filament\Resources\CategoryVisitings\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CategoryVisitingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('icon'),
                TextInput::make('color'),
                MarkdownEditor::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
