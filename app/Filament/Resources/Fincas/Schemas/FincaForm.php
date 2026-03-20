<?php

namespace App\Filament\Resources\Fincas\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class FincaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('productor_id')
                    ->label('Productor')
                    ->required()
                    ->exists('productors', 'id'),
                TextInput::make('numero_catastro')
                    ->label('Número de Catastro')
                    ->required()
                    ->maxLength(255),
                TextInput::make('municipio')
                    ->label('Municipio')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
