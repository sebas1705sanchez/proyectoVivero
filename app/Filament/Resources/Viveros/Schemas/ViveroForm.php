<?php

namespace App\Filament\Resources\Viveros\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class ViveroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('finca_id')
                    ->label('Finca')
                    ->relationship('finca', 'numero_catastro')
                    ->required(),
                TextInput::make('ubicacion')
                    ->required()
                    ->maxLength(255),
                TextInput::make('tipo_cultivo')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
