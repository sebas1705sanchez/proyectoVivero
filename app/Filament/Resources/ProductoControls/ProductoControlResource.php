<?php

namespace App\Filament\Resources\ProductoControls;

use App\Filament\Resources\ProductoControls\Pages\CreateProductoControl;
use App\Filament\Resources\ProductoControls\Pages\EditProductoControl;
use App\Filament\Resources\ProductoControls\Pages\ListProductoControls;
use App\Filament\Resources\ProductoControls\Schemas\ProductoControlForm;
use App\Filament\Resources\ProductoControls\Tables\ProductoControlsTable;
use App\Models\ProductoControl;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductoControlResource extends Resource
{
    protected static ?string $model = ProductoControl::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombre_producto';

    public static function form(Schema $schema): Schema
    {
        return ProductoControlForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductoControlsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductoControls::route('/'),
            'create' => CreateProductoControl::route('/create'),
            'edit' => EditProductoControl::route('/{record}/edit'),
        ];
    }
}
