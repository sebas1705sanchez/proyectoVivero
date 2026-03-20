<?php

namespace App\Filament\Resources\Productors\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FincasRelationManager extends RelationManager
{
    protected static string $relationship = 'fincas';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('numero_catastro')
                    ->required()
                    ->maxLength(255),
                TextInput::make('municipio')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('numero_catastro')
            ->columns([
                TextColumn::make('productor.nombre')->label('Productor')->searchable(),
                TextColumn::make('numero_catastro')
                    ->searchable(),
                TextColumn::make('municipio')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
