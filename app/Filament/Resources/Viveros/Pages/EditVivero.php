<?php

namespace App\Filament\Resources\Viveros\Pages;

use App\Filament\Resources\Viveros\ViveroResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVivero extends EditRecord
{
    protected static string $resource = ViveroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
