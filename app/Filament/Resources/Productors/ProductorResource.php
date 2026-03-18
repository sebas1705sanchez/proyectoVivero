<?php

namespace App\Filament\Resources\Productors;

use App\Filament\Resources\Productors\Pages\CreateProductor;
use App\Filament\Resources\Productors\Pages\EditProductor;
use App\Filament\Resources\Productors\Pages\ListProductors;
use App\Filament\Resources\Productors\Schemas\ProductorForm;
use App\Filament\Resources\Productors\Tables\ProductorsTable;
use App\Models\Productor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\Productors\RelationManagers\FincasRelationManager;

class ProductorResource extends Resource
{
    protected static ?string $model = Productor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return ProductorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductorsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            FincasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductors::route('/'),
            'create' => CreateProductor::route('/create'),
            'edit' => EditProductor::route('/{record}/edit'),
        ];
    }
}
