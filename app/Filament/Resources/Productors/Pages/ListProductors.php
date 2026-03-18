<?php

namespace App\Filament\Resources\Productors\Pages;

use App\Filament\Resources\Productors\ProductorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductors extends ListRecords
{
    protected static string $resource = ProductorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
