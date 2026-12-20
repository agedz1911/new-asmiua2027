<?php

namespace App\Filament\Resources\ScheduleSessions\RelationManagers;

use App\Filament\Resources\ScheduleSessions\ScheduleSessionResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchedulesRelationManager extends RelationManager
{
    protected static string $relationship = 'schedules';

    // protected static ?string $relatedResource = ScheduleSessionResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('topic_title')
                    ->required(),
                TextInput::make('speaker')
                    ->required(),
                TextInput::make('time'),
                Select::make('faculties')
                    ->label('Panelists')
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

    public function table(Table $table): Table
    {
        return $table
            ->heading('Topics')
            ->columns([
                TextColumn::make('topic_title')
                    ->searchable(),
                TextColumn::make('time')
                    ->searchable(),
                TextColumn::make('speaker')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('faculties.name')
                    ->label('Panelists')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make(),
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
            ]);
    }
}
