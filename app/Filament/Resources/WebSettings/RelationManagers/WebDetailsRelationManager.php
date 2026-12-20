<?php

namespace App\Filament\Resources\WebSettings\RelationManagers;

use App\Filament\Resources\WebSettings\WebSettingResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Tables\Columns\TextColumn;

use function Laravel\Prompts\datepicker;

class WebDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'webDetails';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('event_title')
                    ->label('Event Title')
                    ->required(),
                TextInput::make('event_theme')
                    ->label('Event Theme')
                    ->required(),
                TextInput::make('event_date')
                    ->label('Event Date')
                    ->required(),
                TextInput::make('event_date_description')
                    ->label('Event Date Description')
                    ->required(),
                TextInput::make('event_location')
                    ->label('Event Location')
                    ->required(),
                TextInput::make('event_location_description')
                    ->label('Event Location Description')
                    ->required(),
                TextInput::make('whatsapp_icon')
                    ->label('Whatsapp Icon'),
                TextInput::make('instagram_icon')
                    ->label('Instagram Icon'),
                TextInput::make('mobile_icon')
                    ->label('Mobile Icon'),
                MarkdownEditor::make('event_secretariat')
                    ->label('Event Secretariat')
                    ->required()
                    ->columnSpanFull(),
                MarkdownEditor::make('event_email')
                    ->columnSpanFull()
                    ->label('Event Email')
                    ->required(),
                MarkdownEditor::make('event_phone')
                    ->columnSpanFull()
                    ->label('Event Phone')
                    ->required(),
                MarkdownEditor::make('event_whatsapp')
                    ->columnSpanFull()
                    ->label('Event Whatsapp')
                    ->required(),
                MarkdownEditor::make('event_instagram')
                    ->columnSpanFull()
                    ->label('Event Instagram')
                    ->required(),
                MarkdownEditor::make('event_mobile')
                    ->columnSpanFull()
                    ->label('Event Mobile')
                    ->required(),
                DateTimePicker::make('date_countdown')
                    ->native(false)
                    ->label('Date Countdown')
                    ->required(),

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Web Details')
            ->headerActions([
                CreateAction::make(),
            ])
            ->columns([
                TextColumn::make('event_title')->label('Event Title')
                    ->limit(50),
                TextColumn::make('event_theme')->label('Event Theme')
                    ->limit(50),
                TextColumn::make('event_date')->label('Event Date'),
                TextColumn::make('event_location')->label('Event Location'),
                TextColumn::make('whatsapp_icon')->label('Whatsapp Icon'),
                TextColumn::make('instagram_icon')->label('Instagram Icon'),
                TextColumn::make('mobile_icon')->label('Mobile Icon'),
                TextColumn::make('date_countdown')->label('Date Countdown')
                    ->dateTime(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
                ReplicateAction::make(),
                DeleteAction::make(),
                DissociateAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);;
    }
}
