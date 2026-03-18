<?php

namespace App\Filament\Resources\ProductoControls\Pages;

use App\Filament\Resources\ProductoControls\ProductoControlResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductoControls extends ListRecords
{
    protected static string $resource = ProductoControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
