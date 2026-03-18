<?php

namespace App\Filament\Resources\Viveros;

use App\Filament\Resources\Viveros\Pages\CreateVivero;
use App\Filament\Resources\Viveros\Pages\EditVivero;
use App\Filament\Resources\Viveros\Pages\ListViveros;
use App\Filament\Resources\Viveros\Schemas\ViveroForm;
use App\Filament\Resources\Viveros\Tables\ViverosTable;
use App\Models\Vivero;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\Viveros\RelationManagers\LaboresRelationManager;

class ViveroResource extends Resource
{
    protected static ?string $model = Vivero::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'codigo';

    public static function form(Schema $schema): Schema
    {
        return ViveroForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ViverosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            LaboresRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListViveros::route('/'),
            'create' => CreateVivero::route('/create'),
            'edit' => EditVivero::route('/{record}/edit'),
        ];
    }
}
