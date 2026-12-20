<?php

namespace App\Filament\Resources\ScheduleSessions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ScheduleSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_session_id')
                    ->relationship('categorySession', 'name')
                    ->required()
                    ->native(false),
                TextInput::make('title')
                    ->required(),
                DatePicker::make('date')
                    ->native(false)
                    ->required(),
                TextInput::make('time'),
                Select::make('room_id')
                    ->relationship('room', 'name')
                    ->required()
                    ->native(false),
                TextInput::make('moderator'),
                Textarea::make('panelist'),
                Select::make('faculties')
                    ->label('Moderator')
                    ->relationship('faculties', 'name')
                    ->multiple()
                    ->preload()
                    ->native(false),
                TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
