<?php

namespace App\Filament\Resources\Productors\Pages;

use App\Filament\Resources\Productors\ProductorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductor extends EditRecord
{
    protected static string $resource = ProductorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
