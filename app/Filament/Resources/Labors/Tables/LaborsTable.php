<?php

namespace App\Filament\Resources\Labors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class LaborsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vivero.codigo')->label('Vivero'),
                TextColumn::make('productoControl.nombre_producto')->label('Producto de Control'),
                TextColumn::make('fecha_realizacion')->date()->label('Fecha de Realización'),
                TextColumn::make('descripcion')->label('Descripción'),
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
