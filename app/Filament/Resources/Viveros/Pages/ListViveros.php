<?php

namespace App\Filament\Resources\Viveros\Pages;

use App\Filament\Resources\Viveros\ViveroResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListViveros extends ListRecords
{
    protected static string $resource = ViveroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
