<?php

namespace App\Filament\Resources\ProductoControls\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ProductoControlsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('registro_ica')->label('Registro ICA')->searchable(),
                TextColumn::make('nombre_producto')->label('Nombre del Producto')->searchable(),
                TextColumn::make('frecuencia_aplicacion')->label('Frecuencia de Aplicación')->searchable(),
                TextColumn::make('valor_producto')->label('Valor del Producto')->money('COP')->searchable(),
                TextColumn::make('tipo_producto')->label('Tipo de Producto')->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
