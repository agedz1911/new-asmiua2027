<?php

namespace App\Filament\Resources\Venues\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VenueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('url_button'),
                Textarea::make('caption')
                    ->columnSpanFull(),
                MarkdownEditor::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
