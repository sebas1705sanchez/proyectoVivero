<?php

namespace App\Filament\Resources\ProductoControls\Pages;

use App\Filament\Resources\ProductoControls\ProductoControlResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductoControl extends EditRecord
{
    protected static string $resource = ProductoControlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
